<div class="appointment-edit-card">
    <div class="appointment-edit-card-header">
        <div>
            <h3><i class="fas fa-stethoscope"></i> Appointment Information</h3>
            <p>Choose the consultation type and provider.</p>
        </div>
    </div>

    <div class="appointment-edit-card-body">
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
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <div class="form-group" id="doctorSelectWrapper">
            <label for="doctor_id">Select Doctor <span class="text-danger">*</span></label>
            <select name="doctor_id" id="doctor_id" class="form-control appointment-edit-control">
                <option value="">Select Doctor</option>
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->id }}" data-fee="{{ $doctor->consultation_fee }}"
                        {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                        {{ $doctor->name }} — {{ $doctor->speciality }}
                    </option>
                @endforeach
            </select>
            @error('doctor_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group" id="serviceSelectWrapper">
            <label for="service_id">Select Service <span class="text-danger">*</span></label>
            <select name="service_id" id="service_id" class="form-control appointment-edit-control">
                <option value="">Select Service</option>
                @foreach ($services as $service)
                    <option value="{{ $service->id }}" data-fee="{{ $service->price }}"
                        {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>
                        {{ $service->title }}
                    </option>
                @endforeach
            </select>
            @error('service_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
