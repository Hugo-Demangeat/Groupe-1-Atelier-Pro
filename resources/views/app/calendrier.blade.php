@extends('layout')

@section('styles')
	<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="container mt-4">
	<h2>Calendrier des événements</h2>

	<div id="calendar" style="min-height: 650px; margin-top: 20px;"></div>
</div>
@endsection

@section('scripts')
	<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales-all.min.js"></script>

	<script>
		document.addEventListener('DOMContentLoaded', function() {
			var calendarEl = document.getElementById('calendar');
			var events = @json($events ?? []);

			new FullCalendar.Calendar(calendarEl, {
				initialView: 'dayGridMonth',
				locale: 'fr',
				firstDay: 1,
				timeZone: 'UTC',
				headerToolbar: {
					left: 'prev,next today',
					center: 'title',
					right: 'dayGridMonth,timeGridWeek,timeGridDay'
				},
				navLinks: true,
				events: events,
				eventTimeFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
				eventClick: function(info) {
					if (info.event.url) window.location.href = info.event.url;
				}
			}).render();
		});
	</script>
@endsection
