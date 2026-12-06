<div class="appointment-edit-card">
    <div class="appointment-edit-card-header">
        <div class="appointment-edit-section-icon patient-icon">
            <i class="fas fa-user-injured"></i>
        </div>

        <div class="appointment-edit-card-heading">
            <h3>Patient Account</h3>
            <p>Search and select a registered user or guest patient.</p>
        </div>

        <span class="appointment-required-badge">Required</span>
    </div>

    <div class="appointment-edit-card-body">
        <div class="appointment-field">
            <label for="patient_id">
                Select Patient <span>*</span>
            </label>

            <div class="appointment-patient-select" id="appointmentPatientSelect"
                data-default-image="{{ $defaultPatientImage }}" data-ajax-url="{{ route('ajax.appointment') }}">

                {{-- Native select for Laravel form submission --}}
                <select name="patient_id" id="patient_id" class="appointment-patient-native" aria-hidden="true"
                    tabindex="-1">

                    <option value="">Select Patient</option>

                    <optgroup label="Registered System Users">
                        @foreach ($patients as $patient)
                            <option value="user:{{ $patient->id }}" data-patient-type="user"
                                data-name="{{ $patient->name }}" data-email="{{ $patient->email ?? '' }}"
                                data-phone="{{ $patient->phone ?? '' }}"
                                data-created-at="{{ $patient->patient_sort_timestamp }}"
                                data-avatar="{{ $patient->profile_picture ? asset($patient->profile_picture) : $defaultPatientImage }}"
                                @selected($selectedPatient === 'user:' . $patient->id)>

                                {{ $patient->name }}
                                — {{ $patient->email ?? ($patient->phone ?? 'No contact') }}
                            </option>
                        @endforeach
                    </optgroup>

                    <optgroup label="Patients Without Accounts">
                        @foreach ($guestPatients as $guest)
                            <option value="appointment:{{ $guest->id }}" data-patient-type="guest"
                                data-name="{{ $guest->name }}" data-email="{{ $guest->email ?? '' }}"
                                data-phone="{{ $guest->phone ?? '' }}"
                                data-created-at="{{ $guest->patient_sort_timestamp }}"
                                data-avatar="{{ $defaultPatientImage }}" @selected($selectedPatient === 'appointment:' . $guest->id)>

                                {{ $guest->name }}
                                — {{ $guest->email ?? ($guest->phone ?? 'No contact') }}
                                (Guest Patient)
                            </option>
                        @endforeach
                    </optgroup>
                </select>

                {{-- Custom searchable selector --}}
                <button type="button" class="appointment-patient-trigger" id="appointmentPatientTrigger"
                    aria-expanded="false" aria-controls="appointmentPatientDropdown">

                    <span class="appointment-patient-trigger-content">
                        <img src="{{ $defaultPatientImage }}" class="appointment-patient-avatar"
                            id="appointmentPatientAvatar" alt="Patient">

                        <span class="appointment-patient-trigger-info">
                            <span class="appointment-patient-trigger-name" id="appointmentPatientName">
                                Select a patient
                            </span>

                            <span class="appointment-patient-trigger-contact" id="appointmentPatientContact">
                                Search by name, email or phone
                            </span>
                        </span>
                    </span>

                    <i class="fas fa-chevron-down appointment-patient-trigger-arrow"></i>
                </button>

                {{-- Searchable dropdown --}}
                <div class="appointment-patient-dropdown" id="appointmentPatientDropdown">

                    <div class="appointment-patient-search">
                        <i class="fas fa-search"></i>

                        <input type="search" id="appointmentPatientSearch"
                            placeholder="Search patient name, email or phone..." autocomplete="off">
                    </div>

                    <div class="appointment-patient-options" id="appointmentPatientOptions" role="listbox"
                        aria-label="Patients">
                    </div>
                </div>
            </div>

            @error('patient_id')
                <small class="appointment-patient-native-error">
                    {{ $message }}
                </small>
            @enderror

            <small class="appointment-field-help">
                Search registered users and guest patients by name, email or phone.
                Selecting a patient retrieves their information automatically.
            </small>
        </div>
    </div>
</div>
