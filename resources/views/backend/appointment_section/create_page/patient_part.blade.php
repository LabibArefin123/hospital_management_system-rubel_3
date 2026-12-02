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

            <div class="appointment-input-wrapper">
                <i class="fas fa-user-circle"></i>

                <select name="patient_id" id="patient_id" ></select>
                    <option value="">Choose a patient account</option>

                    @foreach ($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->name }} — {{ $patient->email }}
                        </option>
                    @endforeach

                </select>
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
