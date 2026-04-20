class Slider {
    start = null;
    end = null;
    elements = null;

    isStart = null;
    firstSlide = null;
    endSlide = null;
    startOrder = 0;
    elementsArray = null;

    margin = null;

    constructor(element, margin){
        this.margin = margin;
        this.start = element.querySelector('.start');
        this.end = element.querySelector('.end');
        this.elements = element.querySelectorAll('.slides > .slide');

        this.elementsArray = Array.from(this.elements);
        this.firstSlide = this.elements[0];
        this.endSlide = this.elements[this.elements.length-1];

        this.startOrder = 0;

        this.setEvents();
    }
    setEvents(){
        this.start.addEventListener('click', BX.delegate(this.nextSlide, this));
        this.end.addEventListener('click', BX.delegate(this.previewSlide, this));
    }
    resetOrder(elements) {
        for (let i = 0; i < elements.length; i++) {
            elements[i].style.order = 0;
        }
    }
    nextSlide() {
        if (this.isStart) return;
        this.isStart = true;
        let slide = this.elementsArray.shift();
        if (!slide.style.order) slide.style.order = this.startOrder;

        if (slide === this.firstSlide) {
            this.resetOrder(this.elements);
            slide.style.order = 0;
        }

        let animation = slide.animate([
            {marginLeft: '1%'},
            {marginLeft: '-'+this.margin},
        ], 1000);
        animation.addEventListener('finish', BX.delegate(function () {
            slide.style.marginLeft = '1%';
            slide.style.order = Number(slide.style.order) + 1;
            this.elementsArray.push(slide);
            this.isStart = false;
        }, this));
    }
    previewSlide() {
        if (this.isStart) return;
        this.isStart = true;
        let needSlide = this.elementsArray.pop();

        if (!needSlide.style.order) needSlide.style.order = this.startOrder;
        if (needSlide === this.endSlide) {
            this.resetOrder(this.elements);
        }
        needSlide.style.order = -1;
        needSlide.style.marginLeft = '-'+this.margin;
        let animation = needSlide.animate([
            {marginLeft: '-'+this.margin},
            {marginLeft: '1%'},
        ], 1000);

        animation.addEventListener('finish', BX.delegate(function () {
            needSlide.style.marginLeft = '1%';
            this.elementsArray.unshift(needSlide);
            this.isStart = false;
        }, this));


    }
}

BX.ready(function () {
    let elements = document.querySelectorAll('.slider-1');
    for(let i =0; i<elements.length; i++) {
        new Slider(elements[i],'24%');
    }
    elements = document.querySelectorAll('.slider-2');
    for(let i =0; i<elements.length; i++) {
        new Slider(elements[i],'32%');
    }
    elements = document.querySelectorAll('.slider-3');
    for(let i =0; i<elements.length; i++) {
        new Slider(elements[i],'49%');
    }
    elements = document.querySelectorAll('.slider-4');
    for(let i =0; i<elements.length; i++) {
        new Slider(elements[i],'99%');
    }
});
