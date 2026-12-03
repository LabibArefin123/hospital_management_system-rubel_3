<div class="appointment-create-card">
    <div class="appointment-create-card-header">
        <div class="appointment-create-section-icon patient-icon">
            <i class="fas fa-user"></i>
        </div>

        <div>
            <h3>Patient Account</h3>
            <p>Select the registered patient account for this appointment.</p>
        </div>

        <span class="appointment-required-badge">Required</span>
    </div>

    <div class="appointment-create-card-body">
        <div class="appointment-field">
            <label for="patient_id">
                Select Patient <span>*</span>
            </label>

            <div class="appointment-patient-select" id="appointmentPatientSelect">

                <select name="patient_id" id="patient_id" class="appointment-patient-native">
                    <option value="">Choose a patient account</option>

                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" data-name="{{ $patient->name }}"
                            data-email="{{ $patient->email }}" data-phone="{{ $patient->phone ?? '' }}"
                            data-avatar="{{ $patient->profile_picture ? asset($patient->profile_picture) : asset('uploads/images/default.jpg') }}"
                            {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} — {{ $patient->email }}
                        </option>
                    @endforeach
                </select>

                <button type="button" class="appointment-patient-trigger" id="appointmentPatientTrigger"
                    aria-haspopup="listbox" aria-expanded="false">

                    <span class="appointment-patient-trigger-content">
                        <img src="{{ asset('uploads/images/default.jpg') }}" alt="Patient"
                            class="appointment-patient-avatar" id="appointmentPatientAvatar">

                        <span class="appointment-patient-trigger-info">
                            <span class="appointment-patient-trigger-name" id="appointmentPatientName">
                                Choose a patient account
                            </span>

                            <span class="appointment-patient-trigger-contact" id="appointmentPatientContact">
                                Search by patient name, email or phone
                            </span>
                        </span>
                    </span>

                    <i class="fas fa-chevron-down appointment-patient-trigger-arrow"></i>
                </button>

                <div class="appointment-patient-dropdown" id="appointmentPatientDropdown">

                    <div class="appointment-patient-search">
                        <i class="fas fa-search"></i>

                        <input type="text" id="appointmentPatientSearch" placeholder="Search patients..."
                            autocomplete="off">
                    </div>

                    <div class="appointment-patient-options" id="appointmentPatientOptions" role="listbox"
                        aria-label="Registered patients">
                    </div>
                </div>
            </div>

            @error('patient_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

            <small class="appointment-field-help">
                Only accounts assigned the patient user role are listed.
            </small>
        </div>

        @if ($patients->isEmpty())
            <div class="appointment-no-patients">
                <i class="fas fa-info-circle"></i>
                No patient accounts are currently available.
            </div>
        @endif
    </div>
</div>
