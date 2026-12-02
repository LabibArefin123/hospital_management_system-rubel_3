<div class="appointment-create-card">

    <div class="appointment-create-card-header">

        <div class="appointment-create-section-icon details-icon">
            <i class="fas fa-address-card"></i>
        </div>

        <div>
            <h3>Patient Information</h3>
            <p>Enter the patient's details for this appointment record.</p>
        </div>

    </div>

    <div class="appointment-create-card-body">

        <div class="appointment-form-grid">

            <div class="appointment-field">
                <label for="name">Patient Name <span>*</span></label>

                <div class="appointment-input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        placeholder="Enter patient name">
                </div>

                @error('name')
                    <small class="appointment-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="appointment-field">
                <label for="phone">Phone Number <span>*</span></label>

                <div class="appointment-input-wrapper">
                    <i class="fas fa-phone"></i>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                        placeholder="Enter phone number">
                </div>

                @error('phone')
                    <small class="appointment-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="appointment-field">
                <label for="age">Age <span>*</span></label>

                <div class="appointment-input-wrapper">
                    <i class="fas fa-calendar"></i>
                    <input type="number" name="age" id="age" min="1" max="120"
                        value="{{ old('age') }}" placeholder="Patient age">
                </div>

                @error('age')
                    <small class="appointment-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="appointment-field">
                <label for="gender">Gender <span>*</span></label>

                <div class="appointment-input-wrapper">
                    <i class="fas fa-venus-mars"></i>

                    <select name="gender" id="gender">
                        <option value="">Select gender</option>
                        <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>

                @error('gender')
                    <small class="appointment-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="appointment-field appointment-field-full">
                <label for="email">Email Address</label>

                <div class="appointment-input-wrapper">
                    <i class="fas fa-envelope"></i>

                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        placeholder="Enter email address (optional)">
                </div>

                @error('email')
                    <small class="appointment-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

    </div>

</div>
