<div class="appointment-create-card">

    <div class="appointment-create-card-header">
        <div class="appointment-create-section-icon schedule-icon">
            <i class="fas fa-calendar-alt"></i>
        </div>

        <div>
            <h3>Appointment Schedule</h3>
            <p>Choose an available date and time slot.</p>
        </div>
    </div>

    <div class="appointment-create-card-body">

        <div class="appointment-field">

            <label for="schedule_id">
                Available Schedule <span>*</span>
            </label>

            <div class="appointment-input-wrapper">
                <i class="fas fa-clock"></i>

                <select name="schedule_id" id="schedule_id" required disabled>

                    <option value="">
                        Select a doctor or service first
                    </option>

                    @foreach ($doctorSchedules as $schedule)
                        <option value="{{ $schedule->id }}" data-type="doctor" data-item-id="{{ $schedule->doctor_id }}"
                            {{ old('schedule_id') == $schedule->id && old('type', 'doctor') === 'doctor' ? 'selected' : '' }}>

                            {{ $schedule->doctor->name ?? 'Doctor' }}
                            —
                            {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                            —
                            {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}

                        </option>
                    @endforeach

                    @foreach ($serviceSchedules as $schedule)
                        <option value="{{ $schedule->id }}" data-type="service"
                            data-item-id="{{ $schedule->service_id }}"
                            {{ old('schedule_id') == $schedule->id && old('type') === 'service' ? 'selected' : '' }}>

                            {{ $schedule->service->title ?? 'Service' }}
                            —
                            {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                            —
                            {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}

                        </option>
                    @endforeach

                </select>
            </div>

            @error('schedule_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

            <small class="appointment-field-help">
                Only future, unbooked schedule slots are displayed.
            </small>

        </div>

        <div class="appointment-cash-notice">

            <div class="appointment-cash-notice-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>

            <div>
                <strong>Payment Method: Cash</strong>
                <p>
                    Appointments created from the backend are recorded as
                    cash payments pending confirmation.
                </p>
            </div>

        </div>

    </div>
</div>
