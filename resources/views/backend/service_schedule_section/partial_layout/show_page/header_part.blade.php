<div class="service-show-header">

    <div class="service-show-heading">
        <div class="service-show-heading-icon">
            <i class="fas fa-calendar-check"></i>
        </div>

        <div>
            <h1>Service Schedule Details</h1>
            <p>View service availability, schedule and appointment information.</p>
        </div>
    </div>

    <div class="service-show-actions">

        <a href="{{ route('service-schedules.index') }}" class="service-action-btn service-back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Schedules</span>
        </a>

        <a href="{{ route('service-schedules.edit', $schedule->id) }}" class="service-action-btn service-edit-btn">
            <i class="fas fa-edit"></i>
            <span>Edit Schedule</span>
        </a>

    </div>

</div>
