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

        {{-- Appointment Type --}}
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
        {{-- Doctor Selection --}}
        <div class="appointment-field appointment-provider-field" id="doctorSelectWrapper">
            <label for="doctor_id">
                Select Doctor <span>*</span>
            </label>

            <div class="appointment-provider-control">

                <div class="appointment-input-wrapper">
                    <i class="fas fa-user-md"></i>

                    <select name="doctor_id" id="doctor_id">
                        <option value="">Choose a doctor</option>

                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" data-name="{{ $doctor->name }}"
                                data-email="{{ $doctor->user->email ?? ($doctor->email ?? '') }}"
                                data-speciality="{{ $doctor->speciality }}"
                                data-image="{{ $doctor->image ? asset($doctor->image) : $defaultPatientImage }}"
                                data-default-image="{{ $defaultPatientImage }}"
                                data-experience="{{ $doctor->experience_years ?? 0 }}"
                                data-patients="{{ $doctor->total_patients ?? 0 }}"
                                data-success-rate="{{ $doctor->success_rate ?? 0 }}"
                                data-fee="{{ $doctor->consultation_fee ?? 0 }}"
                                data-qualification="{{ $doctor->qualification ?? '' }}"
                                data-location="{{ $doctor->location ?? '' }}"
                                data-availability="{{ $doctor->availability ?? '' }}"
                                data-about="{{ $doctor->about ?? '' }}"
                                {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }} — {{ $doctor->speciality }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="button" id="viewDoctorButton" class="provider-view-button provider-modal-trigger"
                    data-bs-toggle="modal" data-bs-target="#doctorModal" hidden>
                    <i class="fas fa-eye"></i>
                    <span>View Doctor</span>
                </button>

            </div>

            @error('doctor_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror
        </div>


        {{-- Service Selection --}}
        <div class="appointment-field appointment-provider-field" id="serviceSelectWrapper">
            <label for="service_id">
                Select Healthcare Service <span>*</span>
            </label>

            <div class="appointment-provider-control">

                <div class="appointment-input-wrapper">
                    <i class="fas fa-notes-medical"></i>

                    <select name="service_id" id="service_id">
                        <option value="">Choose a service</option>

                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" data-title="{{ $service->title }}"
                                data-price="{{ $service->price ?? 0 }}"
                                data-image="{{ $service->image ? asset($service->image) : $defaultPatientImage }}"
                                data-default-image="{{ $defaultPatientImage }}"
                                data-description="{{ $service->description ?? '' }}"
                                data-instructions="{{ is_array($service->instructions ?? null) ? json_encode($service->instructions) : $service->instructions ?? '' }}"
                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="button" id="viewServiceButton" class="provider-view-button provider-modal-trigger"
                    data-bs-toggle="modal" data-bs-target="#serviceModal" hidden>
                    <i class="fas fa-eye"></i>
                    <span>View Service</span>
                </button>

            </div>

            @error('service_id')
                <small class="appointment-field-error">{{ $message }}</small>
            @enderror
        </div>

        {{-- Hidden triggers: reuse the existing global modal system --}}
        <button type="button" id="doctorProviderModalTrigger" class="provider-modal-trigger d-none"
            data-bs-toggle="modal" data-bs-target="#doctorModal" aria-hidden="true" tabindex="-1"></button>

        <button type="button" id="serviceProviderModalTrigger" class="provider-modal-trigger d-none"
            data-bs-toggle="modal" data-bs-target="#serviceModal" aria-hidden="true" tabindex="-1"></button>

    </div>
</div>
