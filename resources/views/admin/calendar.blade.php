@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <div class="row">

        <!-- LEFT -->
        <div class="col-md-3">
            <div class="iq-card">
                <div class="iq-card-body">
                    <input type="text" class="flatpicker form-control">
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="col-md-9">
            <div class="iq-card">
                <div class="iq-card-header d-flex justify-content-between">
                    <h4 class="card-title">Book Appointment</h4>
                </div>
                <div class="iq-card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    let calendarEl = document.getElementById('calendar');

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 600,

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        events: [
            {
                title: 'Rendez-vous Client',
                start: '2026-04-26 10:00:00'
            },
            {
                title: 'Meeting',
                start: '2026-04-27'
            }
        ],

        selectable: true,

        select: function(info) {
            alert("Date sélectionnée: " + info.startStr);
        }
    });

    calendar.render();

});
</script>
@endpush
@endsection
