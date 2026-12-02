  <div class="appointment-create-card">
      <div class="appointment-create-card-header">
          <div>
              <h3><i class="fas fa-address-card"></i> Patient Details</h3>
              <p>Update the patient's appointment contact information.</p>
          </div>
      </div>

      <div class="appointment-create-card-body">
          <div class="row">
              <div class="col-md-6 form-group">
                  <label for="name">Patient Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" id="name" class="form-control appointment-create-control"
                      value="{{ old('name', $appointment->name) }}">
                  @error('name')
                      <small class="text-danger">{{ $message }}</small>
                  @enderror
              </div>

              <div class="col-md-6 form-group">
                  <label for="phone">Phone Number <span class="text-danger">*</span></label>
                  <input type="text" name="phone" id="phone" class="form-control appointment-create-control"
                      value="{{ old('phone', $appointment->phone) }}">
                  @error('phone')
                      <small class="text-danger">{{ $message }}</small>
                  @enderror
              </div>

              <div class="col-md-4 form-group">
                  <label for="age">Age <span class="text-danger">*</span></label>
                  <input type="number" name="age" id="age" min="1" max="120"
                      class="form-control appointment-create-control" value="{{ old('age', $appointment->age) }}">
                  @error('age')
                      <small class="text-danger">{{ $message }}</small>
                  @enderror
              </div>

              <div class="col-md-4 form-group">
                  <label for="gender">Gender <span class="text-danger">*</span></label>
                  <select name="gender" id="gender" class="form-control appointment-create-control">
                      <option value="">Select Gender</option>
                      <option value="Male" {{ old('gender', $appointment->gender) === 'Male' ? 'selected' : '' }}>Male
                      </option>
                      <option value="Female" {{ old('gender', $appointment->gender) === 'Female' ? 'selected' : '' }}>
                          Female
                      </option>
                  </select>
                  @error('gender')
                      <small class="text-danger">{{ $message }}</small>
                  @enderror
              </div>

              <div class="col-md-4 form-group">
                  <label for="email">Email Address</label>
                  <input type="email" name="email" id="email" class="form-control appointment-create-control"
                      value="{{ old('email', $appointment->email) }}">
                  @error('email')
                      <small class="text-danger">{{ $message }}</small>
                  @enderror
              </div>
          </div>
      </div>
  </div>
