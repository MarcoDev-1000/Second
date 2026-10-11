document.addEventListener("DOMContentLoaded", function () {
  var calendarEl = document.getElementById("calendar");

  var calendar = new FullCalendar.Calendar(calendarEl, {
    headerToolbar: {
      left: "prev,next today",
      center: "title",
      right: "dayGridMonth,timeGridWeek,timeGridDay,listWeek",
    },

    locale: "pt-br",
    navLinks: true, // can click day/week names to navigate views
    selectable: true,
    selectMirror: true,
    /*     select: function (info) { 
      var title = prompt("Event Title:");
      if (title) {
        calendar.addEvent({
          title: title,
          start: info.start,
          end: info.end,
          allDay: info.allDay,
        });
      }
      calendar.unselect();
    }, */
    /*     eventClick: function (info) {
      if (confirm("Are you sure you want to delete this event?")) {
        info.event.remove();
      }
    }, */
    editable: true,
    dayMaxEvents: true, // allow "more" link when too many events
    events: "../../script/listar_eventos.php",
  });

  calendar.render();
});
