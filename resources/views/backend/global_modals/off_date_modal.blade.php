{{-- Global Friday Off-Day Modal --}}
<div class="schedule-offday-modal" id="scheduleOffdayModal" aria-hidden="true">

    <div class="schedule-offday-backdrop" data-offday-close></div>

    <div class="schedule-offday-dialog" role="dialog" aria-modal="true" aria-labelledby="scheduleOffdayTitle"
        tabindex="-1">

        <div class="schedule-offday-icon">
            <i class="fas fa-calendar-times"></i>
        </div>

        <div class="schedule-offday-content">
            <span class="schedule-offday-badge">
                <i class="fas fa-info-circle"></i>
                Weekly Holiday
            </span>

            <h3 id="scheduleOffdayTitle">
                Friday is an Off Day
            </h3>

            <p id="scheduleOffdayMessage">
                Friday is not available for doctor scheduling.
                Please select another date.
            </p>
        </div>

        <button type="button" class="schedule-offday-close" data-offday-close>
            <i class="fas fa-check"></i>
            Choose Another Date
        </button>

    </div>
</div>
