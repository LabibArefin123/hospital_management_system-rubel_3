  <div class="permission-form-card">
      <div class="permission-card-header">
          <div class="permission-card-heading">
              <div class="permission-card-icon">
                  <i class="fas fa-plus"></i>
              </div>

              <div>
                  <h5>Add New Permission</h5>
                  <p>Create a new system permission.</p>
              </div>
          </div>
      </div>

      <form method="POST" action="{{ route('permissions.store') }}">
          @csrf
          <div class="permission-form-body">
              <div class="permission-form-group">
                  <label for="name">
                      Permission Name
                      <span class="text-danger">*</span>
                  </label>

                  <div class="permission-input-wrapper">
                      <i class="fas fa-lock permission-input-icon"></i>
                      <input type="text" class="form-control permission-name-input" name="name" id="name"
                          value="{{ old('name') }}" placeholder="Enter permission name" autocomplete="off">
                  </div>

                  <small class="permission-form-help">
                      Use a clear name such as
                      <strong>view patients</strong> or
                      <strong>manage appointments</strong>.
                  </small>
              </div>
          </div>

          <div class="permission-form-footer">
              <button type="submit" class="permission-save-btn">
                  <i class="fas fa-save"></i>
                  <span>Save Permission</span>
              </button>
          </div>
      </form>
  </div>
