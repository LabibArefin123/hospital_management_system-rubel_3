<div class="appointment-edit-card">
    <div class="appointment-edit-card-header">
        <div>
            <h3><i class="fas fa-stethoscope"></i> Appointment Information</h3>
            <p>Choose the consultation type and provider.</p>
        </div>
    </div>

    <div class="appointment-edit-card-body">

        {{-- Appointment Type --}}
        <div class="appointment-edit-type-options">
            <label class="appointment-edit-type-option">
                <input type="radio" name="type" value="doctor"
                    {{ old('type', $appointment->type) === 'doctor' ? 'checked' : '' }}>
                <span><i class="fas fa-user-md"></i> Doctor Consultation</span>
            </label>

            <label class="appointment-edit-type-option">
                <input type="radio" name="type" value="service"
                    {{ old('type', $appointment->type) === 'service' ? 'checked' : '' }}>
                <span><i class="fas fa-notes-medical"></i> Healthcare Service</span>
            </label>
        </div>

        @error('type')
            <small class="appointment-field-error">{{ $message }}</small>
        @enderror

        {{-- Doctor Selection --}}
        <div class="appointment-field" id="doctorSelectWrapper">
            <label for="doctor_id">
                Select Doctor <span>*</span>
            </label>

            <div class="appointment-provider-control">
                <div class="appointment-input-wrapper">
                    <i class="fas fa-user-md"></i>

                    <select name="doctor_id" id="doctor_id" class="form-control appointment-edit-control">
                        <option value="">Select Doctor</option>

                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" data-name="{{ $doctor->name }}"
                                data-email="{{ $doctor->user->email ?? ($doctor->email ?? '') }}"
                                data-speciality="{{ $doctor->speciality ?? '' }}"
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
                                {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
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
        <div class="appointment-field" id="serviceSelectWrapper">
            <label for="service_id">
                Select Healthcare Service <span>*</span>
            </label>

            <div class="appointment-provider-control">
                <div class="appointment-input-wrapper">
                    <i class="fas fa-notes-medical"></i>

                    <select name="service_id" id="service_id" class="form-control appointment-edit-control">
                        <option value="">Select Service</option>

                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" data-title="{{ $service->title }}"
                                data-price="{{ $service->price ?? 0 }}"
                                data-image="{{ $service->image ? asset($service->image) : $defaultPatientImage }}"
                                data-default-image="{{ $defaultPatientImage }}"
                                data-description="{{ $service->description ?? '' }}"
                                data-instructions="{{ is_array($service->instructions ?? null) ? json_encode($service->instructions) : $service->instructions ?? '' }}"
                                {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>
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

    </div>
</div>
