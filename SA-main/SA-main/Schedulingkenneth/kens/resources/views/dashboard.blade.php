<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Scheduler App</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />

    <style>
        body {
            margin: 0;
            font-family: Poppins, Arial, sans-serif;
            background: #f0f8ff;
            color: #333;
        }

        header {
            background-color: #00BFFF;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 30px;
        }

        .card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin-top: 0;
            color: #00BFFF;
        }

        #calendar {
            max-width: 1000px;
            margin: 0 auto;
        }
    </style>
</head>
<body>

<header>
    <h1>Scheduler Dashboard</h1>
    <a href="{{ url('/logout') }}">Logout</a>
</header>

<div class="container">
    <div class="card">
        <h2>Welcome, {{ $user_name }}</h2>
        <p>This is your dashboard.</p>
    </div>

    <div class="card">
        <h2>Calendar</h2>
        <div id="calendar"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        height: 600,
        slotMinTime: "06:00:00",
        slotMaxTime: "23:00:00",
        allDaySlot: false,
        selectable: true,
        editable: true,
        slotLabelFormat: { hour: 'numeric', minute: '2-digit', hour12: true },

        eventSources: [
            {
                url: '/events',
                method: 'GET',
                failure: () => alert("Failed loading events.")
            }
        ],

        select: function(info) {
            const title = prompt('Enter event title:');
            if (title) {
                // Send local time exactly as picked
                const start = formatLocal(info.start);
                const end   = formatLocal(info.end);

                fetch('/events', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ title, start, end, allDay: info.allDay })
                })
                .then(res => res.json())
                .then(event => calendar.addEvent(event));
            }
            calendar.unselect();
        },

        eventDrop: function(info) {
            updateEvent(info);
        },

        eventResize: function(info) {
            updateEvent(info);
        },

        eventClick: function(info) {
            if (confirm('Delete this event?')) {
                fetch('/events/' + info.event.id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then(() => info.event.remove());
            }
        }
    });

    calendar.render();

    // Update event
    function updateEvent(info) {
        const start = formatLocal(info.event.start);
        const end   = info.event.end ? formatLocal(info.event.end) : null;

        fetch('/events/' + info.event.id, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ start, end })
        })
        .then(res => res.json())
        .then(updated => {
            info.event.remove();
            calendar.addEvent(updated);
        });
    }

    // Helper: format JS Date → MySQL DATETIME string
    function formatLocal(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth()+1).padStart(2,'0');
        const d = String(date.getDate()).padStart(2,'0');
        const h = String(date.getHours()).padStart(2,'0');
        const min = String(date.getMinutes()).padStart(2,'0');
        const s = '00';
        return `${y}-${m}-${d} ${h}:${min}:${s}`;
    }
});
</script>

</body>
</html>