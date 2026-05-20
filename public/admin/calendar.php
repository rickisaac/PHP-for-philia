<?php require_once __DIR__ . '/../../views/admin_header.php'; ?>
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-sans font-bold text-white">Event Calendar</h1>
</div>
<div class="bg-black/40 border border-white/10 rounded-lg p-6 min-h-[500px]">
    <!-- Calendar Container: Ready for FullCalendar.js initialization -->
    <div id="calendar" class="w-full h-full min-h-[450px]">
        <div class="flex items-center justify-center h-full text-gray-500">
            <p>Calendar integration ready. Add FullCalendar.js to initialize.</p>
        </div>
    </div>
</div>

<script>
    // Plugin-ready calendar initialization stub
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        // Uncomment and initialize when FullCalendar library is loaded:
        // if (typeof FullCalendar !== 'undefined') {
        //     const calendar = new FullCalendar.Calendar(calendarEl, {
        //         initialView: 'dayGridMonth',
        //         themeSystem: 'standard',
        //         events: '/api/events.php', // Endpoint for fetching events
        //         headerToolbar: {
        //             left: 'prev,next today',
        //             center: 'title',
        //             right: 'dayGridMonth,timeGridWeek,timeGridDay'
        //         }
        //     });
        //     calendar.render();
        // }
    });
</script>
        </main>
    </div>
</body>
</html>
