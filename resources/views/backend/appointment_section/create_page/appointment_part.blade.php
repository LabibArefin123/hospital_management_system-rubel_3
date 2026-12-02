<div class="appointment-create-card">

    <div class="appointment-create-card-header">

        <div class="appointment-create-section-icon appointment-icon">
            <i class="fas fa-stethoscope"></i>
        </div>

        <div>
            <h3>Appointment Information</h3>
            <p>Choose the appointment category and healthcare provider.</p>
        </div>

    </div>

    <div class="appointment-create-card-body">

        <div class="appointment-field">

            <label for="type">
                Appointment Type <span>*</span>
            </label>

            <div class="appointment-type-selection">

                <label class="appointment-type-option">
                    <input type="radio" name="type" value="doctor"
                        {{ old('type', 'doctor') === 'doctor' ? 'checked' : '' }}>

                    <span class="appointment-type-option-content">
                        <i class="fas fa-user-md"></i>
                        <strong>Doctor Consultation</strong>
                        <small>Book an appointment with a doctor.</small>
                    </span>
                </label>

                <label class="appointment-type-option">
                    <input type="radio" name="type" value="service"
                        {{ old('type') === 'service' ? 'checked' : '' }}>

                    <span class="appointment-type-option-content">
                        <i class="fas fa-notes-medical"></i>
                        <strong>Healthcare Service</strong>
                        <small>Book a healthcare service.</small>
                    </span>
                </label>

            </div>

            @error('type')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="appointment-field appointment-provider-field" id="doctorSelectWrapper">

            <label for="doctor_id">
                Select Doctor <span>*</span>
            </label>

            <div class="appointment-input-wrapper">
                <i class="fas fa-user-md"></i>

                <select name="doctor_id" id="doctor_id">
                    <option value="">Choose a doctor</option>

                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" data-fee="{{ $doctor->consultation_fee ?? 0 }}"
                            {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }} — {{ $doctor->speciality }}
                        </option>
                    @endforeach

                </select>
            </div>

            @error('doctor_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

        </div>

        <div class="appointment-field appointment-provider-field" id="serviceSelectWrapper">

            <label for="service_id">
                Select Healthcare Service <span>*</span>
            </label>

            <div class="appointment-input-wrapper">
                <i class="fas fa-notes-medical"></i>

                <select name="service_id" id="service_id">
                    <option value="">Choose a service</option>

                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" data-fee="{{ $service->price ?? 0 }}"
                            {{ old('service_id') == $service->id ? 'selected' : '' }}>
                            {{ $service->title }}
                        </option>
                    @endforeach

                </select>
            </div>

            @error('service_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror

        </div>

    </div>

</div>
