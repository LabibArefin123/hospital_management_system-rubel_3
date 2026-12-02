<div class="appointment-edit-card">
    <div class="appointment-edit-card-header">
        <div class="appointment-edit-section-icon patient-icon">
            <i class="fas fa-user-injured"></i>
        </div>

        <div class="appointment-edit-card-heading">
            <h3>Patient Account</h3>
            <p>Select the registered patient for this appointment.</p>
        </div>

        <span class="appointment-required-badge">Required</span>
    </div>

    <div class="appointment-edit-card-body">
        <div class="appointment-field">
            <label for="patient_id">
                Patient Account <span>*</span>
            </label>

            <div class="appointment-input-wrapper">
                <i class="fas fa-user"></i>
                <select name="patient_id" id="patient_id" class="form-control appointment-edit-control" required>
                    <option value="">Select Patient</option>
                    <optgroup label="Registered System Users">
                        @foreach ($patients as $patient)
                            <option value="user:{{ $patient->id }}" data-patient-type="user"
                                data-name="{{ $patient->name }}" data-email="{{ $patient->email }}"
                                data-phone="{{ $patient->phone }}" @selected($appointment->user_id == $patient->id)>
                                {{ $patient->name }}
                                — {{ $patient->email ?? ($patient->phone ?? 'No contact') }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Patients Without Accounts">
                        @foreach ($guestPatients as $guest)
                            <option value="appointment:{{ $guest->id }}" data-patient-type="guest"
                                data-appointment-id="{{ $guest->id }}" data-name="{{ $guest->name }}"
                                data-email="{{ $guest->email }}" data-phone="{{ $guest->phone }}"
                                @selected(!$appointment->user_id && $appointment->id == $guest->id)>
                                {{ $guest->name }}
                                — {{ $guest->email ?? ($guest->phone ?? 'No contact') }}
                                (No Account)
                            </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>

            @error('patient_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

            <small class="appointment-field-help">
                The selected patient's name and email will automatically populate the details below.
            </small>
        </div>
    </div>
</div>
