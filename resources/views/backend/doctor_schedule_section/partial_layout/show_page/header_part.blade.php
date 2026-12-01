<div class="doctor-show-header">

    <div class="doctor-show-heading">

        <div class="doctor-show-heading-icon">
            <i class="fas fa-user-md"></i>
        </div>

        <div>
            <h1>Doctor Schedule Details</h1>
            <p>Manage doctor availability, schedule and patient appointments.</p>
        </div>

    </div>

    <div class="doctor-show-actions">

        <a href="{{ route('doctor-schedules.index') }}" class="doctor-action-btn doctor-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Schedules</span>
        </a>

        <a href="{{ route('doctor-schedules.edit', $schedule->id) }}" class="doctor-action-btn doctor-edit-btn">
            <i class="fas fa-edit"></i>
            <span>Edit Schedule</span>
        </a>

    </div>

</div>
