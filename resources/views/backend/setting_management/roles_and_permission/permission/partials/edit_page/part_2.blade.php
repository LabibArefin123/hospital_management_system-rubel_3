  <div class="permission-edit-form-body">
      <div class="permission-edit-form-group">
          <label for="name"> Permission Name <span class="text-danger">*</span> </label>
          <div class="permission-edit-input-wrapper">
              <i class="fas fa-lock permission-edit-input-icon"></i>

              <input type="text" name="name" id="name" class="form-control permission-edit-input"
                  placeholder="Enter permission name" value="{{ old('name', $permission->name) }}" autocomplete="off"
                  required>
          </div>

          <small class="permission-edit-help">
              Enter a clear and descriptive permission name.
          </small>
      </div>

      <div class="permission-edit-form-group">
          <label for="guard_name">
              Guard
              <span class="text-danger">*</span>
          </label>

          <div class="permission-edit-input-wrapper">
              <i class="fas fa-shield-alt permission-edit-input-icon"></i>

              <input type="text" name="guard_name" id="guard_name" class="form-control permission-edit-input"
                  placeholder="Enter guard name" value="{{ old('guard_name', $permission->guard_name) }}"
                  autocomplete="off" required>
          </div>

          <small class="permission-edit-help">
              Specify the authentication guard used by this permission.
          </small>
      </div>
  </div>
