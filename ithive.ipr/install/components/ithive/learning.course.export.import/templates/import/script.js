class IthiveCourseImport {
    constructor(params) {
        this.step = params.step ?? 1;
        this.textBefore = params.textBefore ?? "";
        this.progress = false;
        this.stop = false;
        this.interval = false;
        this.userId = params.userId;
        this.url = params.url;
        this.linked = false;
        this.form = document.getElementById("ithive-import");

        switch (Number(this.step)) {
            case 1:
                this.fileUpload();
                break;
            case 2:
                this.progressbar();
                this.sliderClose();
                this.startRead();
                break;
            case 3:
                this.selectors = document.querySelectorAll(".setLinked");
                this.fieldName = document.getElementById("field-name");
                this.fieldCode = document.getElementById("field-code");
                this.courseCode = document.querySelector('[name="COURSE_CODE"]');
                this.btn = document.getElementById("ithive-course-import-btn");
                BX.UI.Hint.init(document.querySelector(".ithive-course-import"));
                this.sliderClose();
                this.setLinked();
                this.changeInput();
                this.submitClick();
                break;
            case 4:
                this.progressbar();
                this.dialog();
                this.event();
                this.import();
                break;
            default:
                break;
        }
    }

    // step 1
    fileUpload() {
        this.input = document.querySelector(".ithive-course-import-file");

        if (this.input) {
            this.input.addEventListener("change", () => {
                if (this.input.files.length > 0) {
                    this.submitform();
                }
            });
        }
    }

    // step 1 and 2
    submitform() {
        if (this.form) {
            this.form.submit();
        }
    }

    // step 2
    updateForm(name, val) {
        if (this.form) {
            let input = this.form.querySelector(`[name=${name}]`);

            if (input) {
                input.value = val;
            }
        }
    }

    // step 2
    startRead() {
        this.fileId = document.querySelector('[name="FILE_ID"]').value;

        BX.ajax.runComponentAction(
            "ithive:learning.course.export.import",
            "import",
            {
                mode: "class",
                data: {
                    data: {
                        FILE_ID: this.fileId,
                        TYPE: "upload"
                    }
                }
            }
        ).then(response => {
            if (this.progress) {
                this.progress.update(Number(response.data.PROGRESS));
                document.querySelector(".ithive-course-import .ui-progressbar-text-after").textContent = `${response.data.PROGRESS}%`;
            }
            
            if (response.data.STATUS === "finish") {
                this.submitform();
            } else {
                this.updateForm("FILE_PATH", response.data.PATH);
                this.unpack();
            }
        }).catch(error => {
            this.stop = true;
            console.error(error);
        });
    }

    // step 2
    progressbar() {
        let progress = document.querySelector(".ithive-course-import-process");

        this.progress = new BX.UI.ProgressBar({ 
            textBefore: this.textBefore,
            textAfter: "0%",
            maxValue: 100,
            value: 0,
            column: true
        });

        this.progress.renderTo(progress);
    }

    // step 2 and 3
    sliderClose() {
        document.getElementById("ithive-course-import-close").addEventListener("click", () => {
            BX.SidePanel.Instance.getTopSlider().close();
        });
    }

    // step 2
    unpack() {
        this.filePath = document.querySelector('[name="FILE_PATH"]').value;

        BX.ajax.runComponentAction(
            "ithive:learning.course.export.import",
            "import",
            {
                mode: "class",
                data: {
                    data: {
                        FILE_ID: this.fileId,
                        FILE_PATH: this.filePath,
                        URL: this.url,
                        TYPE: "unpack"
                    }
                }
            }
        );

        this.interval = setInterval(() => {
            this.status();
        }, 500);
    }

    // step 2 and 4
    status() {
        this.fileId = document.querySelector('[name="FILE_ID"]').value;
        clearInterval(this.interval);

        if (Number(this.step) === 4 && this.stop) {
            this.expDialog.close();

            BX.ajax.runComponentAction(
                "ithive:learning.course.export.import",
                "import",
                {
                    mode: "class",
                    data: {
                        data: {
                            FILE_ID: this.fileId,
                            RESULT: {
                                STOP: 1
                            },
                            TYPE: "saveStatus"
                        }
                    }
                }
            ).then(response => {
                BX.SidePanel.Instance.getTopSlider().close();
            });
        } else {
            BX.ajax.runComponentAction(
                "ithive:learning.course.export.import",
                "import",
                {
                    mode: "class",
                    data: {
                        data: {
                            FILE_ID: this.fileId,
                            TYPE: "status"
                        }
                    }
                }
            ).then(response => {
                if (this.progress && response.data.PROGRESS) {
                    this.progress.update(Number(response.data.PROGRESS));
                    document.querySelector(".ithive-course-import .ui-progressbar-text-after").textContent = `${response.data.PROGRESS}%`;
                }

                if (response.data.STATUS) {
                    if (response.data.STATUS === "error") {
                        if (response.data.ERROR) {
                            this.updateForm("CUSTOM_ERROR", response.data.ERROR);
                        }
                    }

                    if (response.data.STATUS === "finish" || response.data.STATUS === "error") {
                        this.updateForm("FILE_PATH", "");
                        this.submitform();
                    } else if (response.data.STATUS === "success") {
                        if (Number(this.step) === 4) {
                            this.stop = true;

                            if (response.data.LINK) {
                                window.parent.location.href = response.data.LINK;
                            }
                        } else {
                            this.updateForm("COURSE", JSON.stringify(response.data.COURSE_INFO));
                            this.submitform();
                        }
                    } else {
                        this.interval = setInterval(() => {
                            this.status();
                        }, 1000);
                    }
                }
            }).catch(error => {
                this.stop = true;
                console.error(error);
            });
        }
    }

    // step 3
    setLinked() {
        if (this.selectors.length > 0) {
            this.selectors.forEach(selector => {
                selector.addEventListener("click", () => {
                    if (selector.classList.contains("active")) {
                        this.linked = true;
                        this.selectors.forEach(sel => {
                            sel.classList.remove("active");
                        });

                        this.fieldCode.setAttribute("disabled", "");
                        this.transliterate(this.fieldName.value);
                    } else {
                        this.linked = false;
                        this.selectors.forEach(sel => {
                            sel.classList.add("active");
                        });

                        this.fieldCode.removeAttribute("disabled");
                    }
                });
            });
        }
    }

    // step 3
    changeInput() {
        if (this.fieldName) {
            this.fieldName.addEventListener("input", () => {
                if (this.linked && this.selectors.length > 0) {
                    setTimeout(() =>  this.transliterate(this.fieldName.value), 500);
                }

                this.labelWarning(this.fieldName);
            });
        }

        if (this.fieldCode) {
            this.fieldCode.addEventListener("input", () => {
                this.labelWarning(this.fieldCode);

                if (this.courseCode) {
                    this.courseCode.value = this.fieldCode.value;
                }
            });
        }
    }

    // step 3
    labelWarning(node) {
        if (node.value === "") {
            node.parentElement.classList.add("ui-ctl-warning");
        } else {
            node.parentElement.classList.remove("ui-ctl-warning");
        }

        this.submitDis();
    }

    // step 3
    transliterate(text) {
        let $this = this;

        BX.translit(text, {
            "max_len": "100",
            "change_case": "L",
            "replace_space": "-",
            "replace_other": "-",
            "delete_repeat_replace": "true",
            "use_google": "true",
            "callback": function (result) {
                $this.fieldCode.value = result;
                $this.labelWarning($this.fieldCode);

                if ($this.courseCode) {
                    $this.courseCode.value = result;
                }
            }
        });
    }

    // step 3
    submitDis() {
        if (this.btn) {
            if (document.querySelector(".ui-ctl-warning")) {
                this.btn.setAttribute("disabled", "");
            } else {
                this.btn.removeAttribute("disabled");
            }
        }
    }

    // step 3
    submitClick() {
        if (this.btn) {
            this.btn.addEventListener("click", (e) => {
                let count = 0;

                if (this.fieldName && this.fieldName.value !== "") {
                    count++;
                }

                if ((this.fieldCode && this.fieldCode.value !== "") || !this.fieldCode) {
                    count++;
                }

                if (Number(count) === 2) {
                    this.submitform();
                }
            });
        }
    }

    // step 4
    import() {
        let fileId = document.querySelector('[name="FILE_ID"]').value,
            filePath = document.querySelector('[name="FILE_PATH"]').value,
            courseInfo = document.querySelector('[name="COURSE"]').value,
            name = document.querySelector('[name="NAME"]').value,
            code = document.querySelector('[name="COURSE_CODE"]').value,
            scorm = document.querySelector('[name="SCORM"]').value;

        BX.ajax.runComponentAction(
            "ithive:learning.course.export.import",
            "import",
            {
                mode: "class",
                data: {
                    data: {
                        USER_ID: this.userId,
                        FILE_ID: fileId,
                        FILE_PATH: filePath,
                        COURSE: courseInfo,
                        COURSE_CODE: code,
                        SCORM: scorm,
                        NAME: name,
                        URL: this.url,
                        TYPE: "import"
                    }
                }
            }
        );

        this.interval = setInterval(() => {
            this.status();
        }, 500);
    }

    // step 4
    dialog() {
        let expDialog = document.querySelector(".ithive-course-import-dialog");
        this.dialogClose = true;

        if (expDialog) {
            window.parent.document.querySelector(".side-panel-overlay").append(expDialog);
            this.expDialog = window.parent.document.querySelector(".ithive-course-import-dialog");

            window.parent.document.getElementById("ithive-course-import-dialog-close").addEventListener("click", () => {
                this.expDialog.close();
                this.dialogClose = true;
            });

            window.parent.document.getElementById("ithive-course-import-dialog-finish").addEventListener("click", () => {
                this.dialogClose = false;
                this.stop = true;
            });
        }
    }

    // step 4
    event() {
        let events = ["SidePanel.Slider:onClose", "SidePanel.Slider:onCloseByEsc"],
            $this = this;

        events.forEach((ev) => {
            BX.addCustomEvent(ev, (e) => {
                if (!$this.stop) {
                    e.denyAction();
                    $this.expDialog.showModal();
                    setTimeout(() => {
                        $this.dialogClose = false;
                    }, 200);
                }
            });
        });

        document.getElementById("ithive-course-import-close").addEventListener("click", () => {
            if (!$this.stop) {
                $this.expDialog.showModal();
                setTimeout(() => {
                    $this.dialogClose = false;
                }, 200);
            } else {
                BX.SidePanel.Instance.getTopSlider().close();
            }
        });

        window.parent.document.addEventListener("keyup", function(e) {
            if (!$this.dialogClose && (e.key === "Escape" || e.code === "Escape" || e.keyCode === 27)) {
                $this.expDialog.close();
                $this.dialogClose = true;
            }
        });

        window.addEventListener("beforeunload", function (e) {
            if (!$this.stop) {
                e.preventDefault();
                e.returnValue = "";
                return e.returnValue;
            }
        });
    }
}
