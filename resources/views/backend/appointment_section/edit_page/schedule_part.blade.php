<div class="appointment-create-card">
    <div class="appointment-create-card-header">
        <div>
            <h3><i class="fas fa-calendar-alt"></i> Appointment Schedule</h3>
            <p>Select an available date and time.</p>
        </div>
    </div>

    <div class="appointment-create-card-body">
        <div class="form-group">
            <label for="schedule_id">Available Schedule <span class="text-danger">*</span></label>
            <select name="schedule_id" id="schedule_id" class="form-control appointment-create-control">
                <option value="">Select Schedule</option>

                @foreach ($doctorSchedules as $schedule)
                    <option value="{{ $schedule->id }}" data-type="doctor"
                        data-item-id="{{ $schedule->doctor_id }}"
                        data-date="{{ \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') }}"
                        data-time="{{ $schedule->time }}"
                        {{ old('schedule_id') == $schedule->id ||
                        ($appointment->type === 'doctor' &&
                            $appointment->doctor_id == $schedule->doctor_id &&
                            \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') ===
                                \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') &&
                            \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i:s') ===
                                \Carbon\Carbon::parse($schedule->time)->format('H:i:s'))
                            ? 'selected'
                            : '' }}>
                        Doctor: {{ $schedule->doctor->name ?? 'Doctor' }}
                        — {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                        at {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
                    </option>
                @endforeach

                @foreach ($serviceSchedules as $schedule)
                    <option value="{{ $schedule->id }}" data-type="service"
                        data-item-id="{{ $schedule->service_id }}"
                        data-date="{{ \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') }}"
                        data-time="{{ $schedule->time }}"
                        {{ old('schedule_id') == $schedule->id ||
                        ($appointment->type === 'service' &&
                            $appointment->service_id == $schedule->service_id &&
                            \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') ===
                                \Carbon\Carbon::parse($schedule->date)->format('Y-m-d') &&
                            \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i:s') ===
                                \Carbon\Carbon::parse($schedule->time)->format('H:i:s'))
                            ? 'selected'
                            : '' }}>
                        Service: {{ $schedule->service->title ?? 'Service' }}
                        — {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                        at {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
                    </option>
                @endforeach
            </select>
            @error('schedule_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="appointment-create-payment-notice">
            <i class="fas fa-info-circle"></i>
            Payment method and appointment status will remain unchanged.
        </div>
    </div>
</div>
