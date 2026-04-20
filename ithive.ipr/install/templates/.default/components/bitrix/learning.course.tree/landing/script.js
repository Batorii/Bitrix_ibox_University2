function JCMenu(sOpenedSections, COURSE_ID)
{
	this.oSections = {};
	this.COURSE_ID = COURSE_ID;

	let aSect = sOpenedSections.split(',');
	for(let i in aSect)
		this.oSections[aSect[i]] = true;

	this.OpenChapter = function(oThis, id)
	{
		let chapterIcon = oThis.querySelector('.chapter-icon');

		if (chapterIcon){
			if (chapterIcon.classList.contains('open')){
				chapterIcon.classList.remove('open')
			} else {
				chapterIcon.classList.add('open')
			}
		}

		if (oThis.parentNode.className == 'selected' || oThis.parentNode.className == '')
		{
			this.oSections[id] = false;
			oThis.parentNode.className = 'close-chapter';
		}
		else
		{
			this.oSections[id] = true;
			oThis.parentNode.className = 'selected';
		}

		let sect='';
		for(let i in this.oSections)
		if(this.oSections[i] == true)
			sect += (sect != ''? ',':'')+i;
		document.cookie = "LEARN_MENU_"+this.COURSE_ID+"=" + sect + "; expires=Thu, 31 Dec 2020 23:59:59 GMT; path=/;";

		return false;
	}
}