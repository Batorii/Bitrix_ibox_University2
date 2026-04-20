//region checkbox-select
BX.IthiveIPRCheckSelect = function (messages ={}) {
    this.messages = messages
    this.checkselect(document.querySelectorAll('.checkselect'))
};

BX.IthiveIPRCheckSelect.prototype = {
    setRadioChecked: function (radio) {
        let parent = BX.findParent(radio, {
                "tag": "div",
                "class": "checkselect"
            }
        );

        let obSelect = BX.findChild(parent, {
                "tag": "select",
                "class": "select-rating"
            },
            true
        );
        if (!!radio.dataset.needclose) {
            document.querySelector('.checkselect-popup').style.display = 'none';
        }
        obSelect.innerHTML = '<option>' + this.messages[radio.value] + '</option>'
    },
    checkselect: function (nodes) {
        let $this = this

        nodes.forEach((target) => {
            let dopAttr = ''
            if(target.classList.contains('disabled')){
                dopAttr = 'disabled = "disabled"'
            }
            target.innerHTML = '<div class="checkselect-popup">' + target.innerHTML + '</div>';
            target.innerHTML =
                '<div class="checkselect-control">' +
                '<select class="select-rating" '+dopAttr+'><option></option></select>' +
                '<div class="checkselect-over"></div>' +
                '</div>' +
                target.innerHTML


            target.querySelectorAll("input[type='radio']:checked").forEach((radio)=>{
                $this.setRadioChecked(radio);
            })

            target.querySelectorAll('input[type="radio"]').forEach((radio)=>{
                BX.bind(radio, 'click', function (){
                    $this.setRadioChecked(this);
                    if(!!target.dataset.id){
                        document.querySelectorAll('.checkselect[data-id="'+target.dataset.id+'"] input[type="radio"]').forEach((input)=>{
                            if((input.value === this.value)&&(input.dataset.number !== this.dataset.number)){
                                input.checked = 'checked'
                                $this.setRadioChecked(input);
                            }
                        })
                    }
                })
            })

            BX.bind(target.querySelector('.checkselect-control'), 'click', function () {
                    document.querySelectorAll('.checkselect-popup').forEach((node) => {
                        node.style.display = 'none'
                    })
                    target.querySelector('.checkselect-popup').style.display = 'block'
                }
            )
        });
        BX.bind(document, 'click', function (e) {
            if (!e.target.closest('.checkselect')) {
                document.querySelectorAll('.checkselect-popup').forEach((node) => {
                    node.style.display = 'none'
                })
            }
        })
    }
}
//endregion