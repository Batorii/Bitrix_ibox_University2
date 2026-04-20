BX.ready(() => {
	LinkEvent = {
		init: function(){
			this.initTimePicker();
			this.initDelEvent();
		},

		initTimePicker: function() {
			$("#add_date_event").click(function(){
				BX.calendar({node: this, bTime: true, bHideTime: false, callback: function(datetime){
						var dt = datetime.getTime() / 1000;

						BX.ajax({
							url: window.location.href,
							data: {
								ajaxCreateEvent: "Y",
								datetime: dt
							},
							method: 'POST',
							dataType: 'html',
							async: true,
							processData: false,
							emulateOnload: false,
							scriptsRunFirst: false,
							onsuccess: function(html){
								let resDom= document.createElement('div');
								resDom.innerHTML= html;

								if (resDom.querySelector('#created-event-error')) {
									alert(resDom.querySelector('#created-event-error').innerHTML)
								} else {
									let eventList = document.querySelector('.list_event_wrap').innerHTML = resDom.querySelector('.list_event_wrap').innerHTML
								}
							}
						});
					}});
			});
		},

		initDelEvent: function() {
			$("body").on("click", ".del_event", function() {
				if (confirm(BX.message("IPR_EVENT_PROP_EVENT_DELETE"))) {
					var eventId = $(this).closest("li").data("id");

					$.ajax({
						url: "",
						type: "POST",
						data: {
							ajaxDeleteEventLink: "Y",
							eventLinkId: eventId
						},
						success: function(res) {
							var lew = $(res).find(".list_event_wrap");
							$(".list_event_wrap").html(lew.html());
						}
					});
				}
			});
		},
	}
	LinkEvent.init();
})

