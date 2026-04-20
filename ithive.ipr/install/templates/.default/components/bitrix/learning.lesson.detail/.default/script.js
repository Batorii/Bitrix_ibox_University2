class LessonDetail {
    constructor() {
        //positioning buttonUp
        const buttonUp = document.querySelector("[data-show-effect='zoomIn']")
        if (buttonUp){
            const lessoncontent = document.querySelector(".learn-right-data")
            lessoncontent.append(buttonUp)
            buttonUp.style.left = 'unset'
            buttonUp.style.right = '70px'
        }
    }
}