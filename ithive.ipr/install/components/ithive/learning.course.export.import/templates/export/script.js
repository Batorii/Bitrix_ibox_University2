class IthiveCourseExport {
    constructor(params) {
        this.courseId = params.courseId;
        this.lessonId = params.lessonId;
        this.landingId = params.landingId;
        this.code = params.code;
        this.count = params.count;
        this.userId = params.userId;
        this.url = params.url;
        this.textBefore = params.textBefore;
        this.progress = false;
        this.stop = false;
        this.interval = false;

        if (this.courseId && this.lessonId && this.url && this.userId) {
            this.dialog();
            this.start();
            this.progressbar();
        }
    }

    dialog() {
        let expDialog = document.querySelector(".ithive-course-export-dialog");
        this.dialogClose = true;

        if (expDialog) {
            window.parent.document.querySelector(".side-panel-overlay").append(expDialog);
            this.expDialog = window.parent.document.querySelector(".ithive-course-export-dialog");

            window.parent.document.getElementById("ithive-course-export-dialog-close").addEventListener("click", () => {
                this.expDialog.close();
                this.dialogClose = true;
            });

            window.parent.document.getElementById("ithive-course-export-dialog-finish").addEventListener("click", () => {
                this.stop = true;
                this.expDialog.close();
                this.check();
            });
        }
    }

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

        document.getElementById("ithive-course-export-close").addEventListener("click", () => {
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

    start() {
        let btn = document.getElementById("ithive-course-export-btn");

        if (btn) {
            btn.addEventListener("click", () => {
                this.startExport();
                this.export();
                this.interval = setInterval(() => {
                    this.check();
                }, 1000);
            });
        }
    }

    export() {
        this.event();

        BX.ajax.runComponentAction(
            "ithive:learning.course.export.import",
            "export",
            {
                mode: "class",
                data: {
                    data: {
                        USER_ID: this.userId,
                        COURSE_ID: this.courseId,
                        LESSON_ID: this.lessonId,
                        LANDING_ID: this.landingId,
                        CODE: this.code,
                        COUNT: this.count,
                        URL: this.url,
                        TYPE: "export"
                    }
                }
            }
        );
    }

    check() {
        clearInterval(this.interval);

        BX.ajax.runComponentAction(
            "ithive:learning.course.export.import",
            "check",
            {
                mode: "class",
                data: {
                    data: {
                        COURSE_ID: this.courseId,
                        USER_ID: this.userId,
                        STOP: this.stop ? 1 : 0,
                        TYPE: "export"
                    }
                }
            }
        ).then(response => {
            if (this.stop) {
                BX.SidePanel.Instance.getTopSlider().close();
            } else {
                if (this.progress) {
                    this.progress.update(Number(response.data.PROGRESS));
                    document.querySelector(".ithive-course-export .ui-progressbar-text-after").textContent = `${response.data.PROGRESS}%`;
                }

                if (response.data.STATUS === "finish") {
                    this.finish(response.data.LINK);
                } else if (response.data.STATUS === "error") {
                    this.finish("", true);
                } else {
                    this.interval = setInterval(() => {
                        this.check();
                    }, 1500);
                }
            }
        }).catch(error => {
            this.stop = true;
            console.error(error);
        });
    }

    progressbar() {
        let progress = document.querySelector(".ithive-course-export-process");

        this.progress = new BX.UI.ProgressBar({ 
            textBefore: this.textBefore,
            textAfter: "0%",
            maxValue: 100,
            value: 0,
            column: true
        });

        this.progress.renderTo(progress);
    }

    startExport() {
        document.querySelector(".ithive-course-export-container").remove();
        document.getElementById("ithive-course-export-btn").remove();
        document.querySelector(".ithive-course-export .ui-progressbar-text-after").textContent = "0%";
        document.querySelector(".ithive-course-export-process").classList.remove("ithive-course-export-dnone");
        document.getElementById("ithive-course-export-close").classList.remove("ithive-course-export-dnone");
    }

    finish(link = "", error = false) {
        this.stop = true;
        this.progress.finish();

        if (error || link === "") {
            document.querySelector(".ui-progressbar-text-before").textContent = "An error has occurred";
        } else {
            let a = document.createElement("a");
            a.setAttribute("href", link);
            a.click();
        }
    }
}
