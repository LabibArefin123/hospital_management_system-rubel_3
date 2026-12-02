<div class="appointment-page-header">

    <div class="appointment-page-heading">

        <div class="appointment-page-icon">
            <i class="fas fa-calendar-check"></i>
        </div>

        <div>
            <h1>Appointment Management</h1>
            <p>Manage doctor consultations and healthcare service appointments.</p>
        </div>

    </div>

    <div class="appointment-header-actions">

        <div class="appointment-page-summary">
            <span>
                <i class="fas fa-calendar-alt"></i>
                {{ ($doctorAppointments?->total() ?? 0) + ($serviceAppointments?->total() ?? 0) }}
                Total
            </span>
        </div>

        @role('admin')
            <a href="{{ route('appointments.create') }}" class="appointment-create-index-btn">
                <i class="fas fa-plus"></i>
                Create Appointment
            </a>
        @endrole

    </div>

</div>
