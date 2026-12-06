<div class="appointment-create-card appointment-patient-card">
    <div class="appointment-create-card-header">
        <div class="appointment-create-section-icon patient-icon">
            <i class="fas fa-user"></i>
        </div>
        <div>
            <h3>Patient Account</h3>
            <p>Select a registered patient or a previously recorded guest patient.</p>
        </div>

        <span class="appointment-required-badge">Required</span>
    </div>

    <div class="appointment-create-card-body">
        <div class="appointment-field">
            <label for="patient_id">Select Patient <span>*</span></label>

            <div class="appointment-patient-select" id="appointmentPatientSelect"
                data-default-image="{{ $defaultPatientImage }}" data-ajax-url="{{ route('ajax.appointment') }}">

                {{-- Native select for form submission --}}
                <select name="patient_id" id="patient_id" class="appointment-patient-native">   

                    <option value="">New Patient / Enter Details Manually</option>

                    @foreach ($patients as $patient)
                        <option value="user:{{ $patient->id }}" data-patient-type="user"
                            data-name="{{ $patient->name }}" data-email="{{ $patient->email ?? '' }}"
                            data-phone="{{ $patient->phone ?? '' }}"
                            data-avatar="{{ $patient->profile_picture ? asset($patient->profile_picture) : $defaultPatientImage }}"
                            @selected(old('patient_id') === 'user:' . $patient->id)>

                            {{ $patient->name }}
                        </option>
                    @endforeach

                    @foreach ($guestPatients as $guest)
                        <option value="appointment:{{ $guest->id }}" data-patient-type="guest"
                            data-name="{{ $guest->name }}" data-email="{{ $guest->email ?? '' }}"
                            data-phone="{{ $guest->phone ?? '' }}" data-avatar="{{ $defaultPatientImage }}"
                            @selected(old('patient_id') === 'appointment:' . $guest->id)>

                            {{ $guest->name }} — Guest
                        </option>
                    @endforeach
                </select>

                {{-- Custom selector trigger --}}
                <button type="button" class="appointment-patient-trigger" id="appointmentPatientTrigger"
                    aria-haspopup="listbox" aria-expanded="false">

                    <span class="appointment-patient-trigger-content">
                        <img src="{{ $defaultPatientImage }}" alt="Patient" class="appointment-patient-avatar"
                            id="appointmentPatientAvatar">

                        <span class="appointment-patient-info">
                            <span class="appointment-patient-name" id="appointmentPatientName">
                                New Patient / Enter Details Manually
                            </span>

                            <span class="appointment-patient-contact" id="appointmentPatientContact">
                                Search by name, email or phone
                            </span>
                        </span>
                    </span>

                    <i class="fas fa-chevron-down appointment-patient-arrow"></i>
                </button>

                {{-- Searchable dropdown --}}
                <div class="appointment-patient-dropdown" id="appointmentPatientDropdown">

                    <div class="appointment-patient-search">
                        <i class="fas fa-search"></i>

                        <input type="text" id="appointmentPatientSearch" placeholder="Search name, email or phone..."
                            autocomplete="off">
                    </div>

                    <div class="appointment-patient-options" id="appointmentPatientOptions" role="listbox"
                        aria-label="Patients">
                    </div>
                </div>
            </div>

            @error('patient_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

            <small class="appointment-field-help">
                Select a previous patient to retrieve their information automatically,
                or leave empty to enter a new patient's details manually.
            </small>
        </div>
    </div>
</div>
