function removeNavigationContainerWhenTestStart()
{
	let curtAttempt = 0;
    let maxAttempts = 100;
    let interval = setInterval(() => {
        curtAttempt++;
        let navigationNode = document.querySelector('div.learn-right-data').lastElementChild;
        if (navigationNode) {
            navigationNode.remove();
            clearInterval(interval);
        } else {
            if (curtAttempt >= maxAttempts) {
                clearInterval(interval);
            }
        }
    }, 100);
}
function checkForEmpty(warnMessage)
{
	var answers = document.getElementsByName('answer[]');
	if(!answers || answers.length==0)
		answers = document.getElementsByName('answer');
	if(!answers || answers.length==0)
		return true;
	var exAnswers = [];
	for(var i=0;i<answers.length;i++)
	{
		if (answers[i].type == "textarea")
		{
			if (answers[i].value.length > 0)
				return true;
		}
		else
		{
			if(answers[i].selected || answers[i].checked)
				return true;
		}
	}
	return confirm(warnMessage);
}

function checkSorting(warnMessage)
{
	var answers = document.getElementsByName('answer[]');
	if(!answers || answers.length==0)
		return true;
	var exAnswers = [];
	for(var i=0;i<answers.length;i++)
	{
		if (answers[i].value == 0)
			return confirm(warnMessage);
		else
		{
			for(var j=0; j<exAnswers.length;j++)
			{
				if (answers[i].value == exAnswers[j])
					return confirm(warnMessage);
			}
			exAnswers.push(answers[i].value);
		}
	}
	return true;
}

function UpdateClock(seconds)
{
	if(clockID)
		clearTimeout(clockID);

	if (!(seconds >= 0))
		return;

	var SecondsToEnd = seconds;

	var strTime = "";
	var hours = Math.floor(seconds/3600);

	if (hours > 0)
	{
		strTime += (hours < 10 ? "0" : "") + hours + ":";
		seconds = seconds - hours*3600;
	}
	else
	{
		strTime += "00:";
	}

	var minutes = Math.floor(seconds/60);

	if (minutes > 0)
	{
		strTime += (minutes < 10 ? "0" : "") + minutes + ":";
		seconds = seconds - minutes*60;
	}
	else
	{
		strTime += "00:";
	}
	
	var sec = (seconds%60);
	strTime += (sec < 10 ? "0" : "") + sec;

	//alert(strTime);

	document.getElementById("learn-test-timer").innerHTML = strTime;

	clockID = setTimeout("UpdateClock("+(SecondsToEnd-1)+")", 950);
}

$(document).ready(function(){
	$(document).on('click', '.send-cert', function(){
        $.ajax({
            type: "POST",
            url: '',
            data: {
                ACTION: 'CERT_SEND'
            },
            success: function(data) {
                alert(BX.message('LEARNING_SEND_CERT'))
            }
        });
	});

    $(document).on('click', 'body', function(e){
        var divs = $(".images-block-hidden");

        for (var i = 0; i < divs.length; i++) {
            var div = $(divs[i]);
            if (!$(e.target).hasClass('select-image') && !div.is(e.target) && div.has(e.target).length === 0) {
                div.addClass('hidden');
            }
        }

    });

    $(document).on('click', '.select-image', function(e){
        $('.images-block-hidden').addClass('hidden');
        $(this).next().removeClass('hidden');
    });

    $(document).on('click', '.question-select-block', function(e){
        var select = $(this).parent().parent().find('select');

        $('.images-block-hidden').addClass('hidden');

        $(this).parent().parent().find('.answer-image-block').attr('style', $(this).attr('style'));

        select.val($(this).attr('data-image'));

        select.next('a').text(BX.message('CHANGE_IMAGE'));
    });
});