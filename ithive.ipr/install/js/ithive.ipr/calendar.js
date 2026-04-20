class IprCalendarEvents {
    constructor(params) {
        this.selector = params.selector ?? false;
        this.dataId = params.dataId ?? false;
        this.dataFrom = params.dataFrom ?? false;
        this.classHidden = params.classHidden ?? false;
        this.selectorMore = params.selectorMore ?? false;

        if (this.selector && this.dataId && this.dataFrom) {
            this.events();

            if (this.classHidden && this.selectorMore) {
                this.more();
            }
        }
    }

    events() {
        let nodes = document.querySelectorAll(`${this.selector}`);

        if (nodes.length > 0) {
            nodes.forEach(node => {
                node.addEventListener("click", (e) => {
                    e.preventDefault();
                    
                    let id = node.getAttribute(`data-${this.dataId}`),
                        from = node.getAttribute(`data-${this.dataFrom}`);

                    if (BX.Calendar) {
                        new BX.Calendar.SliderLoader(id, {
                            entryDateFrom: from
                        }).show();
                    } else {
                        new window.parent.BX.Calendar.SliderLoader(id, {
                            entryDateFrom: from
                        }).show();
                    }
                });
            });
        }
    }

    more() {
        let nodes = document.querySelectorAll(`.${this.classHidden}`),
            btn = document.querySelector(`${this.selectorMore}`);

        if (nodes.length > 0 && btn) {
            btn.addEventListener("click", () => {
                nodes[0].classList.remove(`${this.classHidden}`);

                nodes = document.querySelectorAll(`.${this.classHidden}`);

                if (nodes.length === 0) {
                    btn.remove();
                }
            });
        }
    }
};
