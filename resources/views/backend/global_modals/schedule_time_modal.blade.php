{{-- Global Schedule Time Restriction Modal --}}
<div class="schedule-time-modal" id="scheduleTimeModal" aria-hidden="true">

    <div class="schedule-time-backdrop" data-time-close></div>

    <div class="schedule-time-dialog" role="dialog" aria-modal="true" aria-labelledby="scheduleTimeTitle" tabindex="-1">

        <div class="schedule-time-icon">
            <i class="fas fa-clock"></i>
        </div>

        <div class="schedule-time-content">

            <span class="schedule-time-badge">
                <i class="fas fa-info-circle"></i>
                Scheduling Hours
            </span>

            <h3 id="scheduleTimeTitle">
                Outside Available Hours
            </h3>

            <p id="scheduleTimeMessage">
                Scheduling is only available between 9:00 AM and 6:00 PM.
                Please select a valid time.
            </p>

            <div class="schedule-time-range">
                <div class="schedule-time-range-item">
                    <i class="fas fa-sun"></i>
                    <span>Opening Time</span>
                    <strong>9:00 AM</strong>
                </div>

                <div class="schedule-time-range-divider"></div>

                <div class="schedule-time-range-item">
                    <i class="fas fa-moon"></i>
                    <span>Closing Time</span>
                    <strong>6:00 PM</strong>
                </div>
            </div>

        </div>

        <button type="button" class="schedule-time-close" data-time-close>
            <i class="fas fa-check"></i>
            Choose Another Time
        </button>

    </div>
</div>
