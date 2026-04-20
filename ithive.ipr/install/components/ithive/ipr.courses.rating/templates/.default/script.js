(function () {
    'use strict';
    BX.namespace('BX.IthiveRatingStars');

    BX.IthiveRatingStars = function (params) {
        this.userId = params.userId
        this.singleVote = params.singleVote
        this.useLikeInput = params.useLikeInput
        if (this.useLikeInput) {
            this.ratingInput = BX(params.ratingId + '_rating_input');
        }
        this.stars = BX(params.starsId)
        this.rating = BX(params.ratingId)
        this.progress = BX(params.progressId)
        this.voteData = {
            course: 0,
            percent: 0,
            count: 0
        };
        this.isDetail=params.isDetail
        if (BX.type.isPlainObject(params.voteData)) {
            if (BX.type.isNumber(params.voteData.course))
                this.voteData.course = params.voteData.course;
            if (BX.type.isNumber(params.voteData.percent))
                this.voteData.percent = this.preparePercent(params.voteData.percent);
            if (BX.type.isNumber(params.voteData.count))
                this.voteData.count = params.voteData.count;
        }
        this.init();
    };

    BX.IthiveRatingStars.prototype = {
        init: function () {
            this.showProgress(this.voteData.percent);
            this.showVotes();

            BX.unbindAll(this.stars);
            BX.unbindAll(this.stars);
            BX.unbindAll(this.stars);

            BX.bind(this.stars, 'mousemove', BX.proxy(this.handlerMouseMove, this));
            BX.bind(this.stars, 'mouseout', BX.proxy(this.handlerMouseOut, this));
            BX.bind(this.stars, 'click', BX.proxy(this.handlerClick, this));
        },
        handlerMouseMove: function (e) {
            var starsPos,
                newPercent;
            if (!BX.type.isElementNode(this.stars))
                return;
            starsPos = BX.pos(this.stars);
            newPercent = ((e.pageX - starsPos.left) / starsPos.width) * 5;
            this.showProgress(this.preparePercent(Math.ceil(newPercent) * 20));
        },
        preparePercent: function (percent) {
            percent = parseInt(percent, 10);
            if (isNaN(percent))
                percent = 0;
            else if (percent > 100)
                percent = 100;
            else if (percent < 0)
                percent = 0;
            return percent;
        },
        showProgress: function (percent) {
            if (!BX.type.isElementNode(this.progress))
                return;

            BX.style(this.progress, 'width', percent.toString() + '%');
        },
        showVotes: function () {
            if (!this.singleVote) {
                if (!BX.type.isElementNode(this.rating))
                return;
                this.rating.innerHTML = " " + this.voteData.count + " ";
            }
        },
        handlerMouseOut: function () {
            if (this.useLikeInput) {
                this.showProgress(this.ratingInput.value * 20);
            } else {
                this.showProgress(this.voteData.percent);
            }
        },
        handlerClick: function (e) {
            var starsPos,
                score;

            var $this = this
            if (!BX.type.isElementNode(this.stars))
                return;

            starsPos = BX.pos(this.stars);
            score = parseInt(Math.ceil(((e.pageX - starsPos.left) / starsPos.width) * 5), 10);

            if (this.useLikeInput) {
                this.ratingInput.value = score;
                $this.showProgress(score * 20);
            } else {
                BX.ajax.runComponentAction('ithive:ipr.courses.rating',
                    'toVote', {
                        mode: 'class',
                        data: {
                            score: score,
                            user: this.userId,
                            course: this.voteData.course,
                        },
                    })
                    .then(function (response) {
                    $this.voteData.count = response.data['COUNT']
                    $this.voteData.percent=response.data['PERCENT']
                    $this.showVotes()
                    $this.showProgress($this.voteData.percent)
                    if ($this.isDetail){
                        BX('rating-ready').style.display='block'
                        BX('rating').style.display='none'
                    }
                })
            }
        },
    }
})()