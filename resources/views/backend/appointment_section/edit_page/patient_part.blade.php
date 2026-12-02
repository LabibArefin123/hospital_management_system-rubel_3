<div class="appointment-create-card">
    <div class="appointment-create-card-header">
        <div>
            <h3><i class="fas fa-user-injured"></i> Patient Account</h3>
            <p>Select the registered patient for this appointment.</p>
        </div>
    </div>

    <div class="appointment-create-card-body">
        <div class="form-group">
            <label for="patient_id">Patient Account <span class="text-danger">*</span></label>
            <select name="patient_id" id="patient_id" class="form-control appointment-create-control">
                <option value="">Select Patient</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" data-name="{{ $patient->name }}"
                        data-email="{{ $patient->email }}"
                        {{ old('patient_id', $appointment->user_id) == $patient->id ? 'selected' : '' }}>
                        {{ $patient->name }} — {{ $patient->email }}
                    </option>
                @endforeach
            </select>
            @error('patient_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
    </div>
</div>
