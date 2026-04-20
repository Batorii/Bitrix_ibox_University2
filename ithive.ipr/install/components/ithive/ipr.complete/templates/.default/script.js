BX.namespace("BX.Ithive.IPR.Complete");

BX['Ithive'].IPR.Complete = {
    /* region Common */
    /**
    * Object initialization
    * @param params
    */
    init: function (params) {
        this.object = params;

        this.checkClick();
        this.btnClick();
    },

    checkClick: function () {
        let profileSet = document.querySelector('[name="profile_settings"]'),
            workPos = document.querySelector('[name="work_position"]'),
            ufPos  = document.querySelector('[name="uf_position"]');

        if (profileSet) {
            profileSet.addEventListener("click", function(e) {
                if (workPos) {
                    workPos.checked = profileSet.checked;
                }

                if (ufPos) {
                    ufPos.checked = profileSet.checked;
                }
            });

            if (workPos) {
                workPos.addEventListener("click", function(e) {
                    let check = workPos.checked;

                    if ((ufPos && ufPos.checked === check) || !ufPos || check === true) {
                        profileSet.checked = check;
                    }
                });
            }

            if (ufPos) {
                ufPos.addEventListener("click", function(e) {
                    let check = ufPos.checked;
                    
                    if ((workPos && workPos.checked === check) || !workPos || check === true) {
                        profileSet.checked = check;
                    }
                });
            }
        }
    },

    btnClick: function () {
        let btns = document.querySelectorAll(".ipr-complete button"),
            $this = this;

        btns.forEach(el => {
            el.addEventListener("click", function() {
                let id = el.getAttribute("id");

                if (id === "ipr-complete-close") {
                    BX.SidePanel.Instance.close();
                } else if (
                    id === "ipr-complete-finish-sotr" || id === "ipr-complete-finish-adm" ||
                    id === "ipr-complete-resume-sotr" || id === "ipr-complete-resume-adm"
                ) {
                    if (id === "ipr-complete-finish-adm") {
                        let nextProgram = document.querySelector('[name="next_program"]'),
                            workPos = document.querySelector('[name="work_position"]'),
                            ufPos  = document.querySelector('[name="uf_position"]');

                        $this.object.checkNextProgram = (nextProgram && nextProgram.checked) ? "Y" : "N";
                        $this.object.checkWorkPos = (workPos && workPos.checked) ? "Y" : "N";
                        $this.object.checkUfPos = (ufPos && ufPos.checked) ? "Y" : "N";
                    }

                    $this.object.action = id.replace("ipr-complete-", "");
                    BX.ajax.post(
                        $this.object.ajaxURL,
                        $this.object,
                        function (data) {
                            if (data === "success") {
                                BX.SidePanel.Instance.getTopSlider().fireEvent("onReload");
                            } else {
                                alert ($this.object.textError);
                            }
                        }
                    );
                }
            });
        });
    }
};
