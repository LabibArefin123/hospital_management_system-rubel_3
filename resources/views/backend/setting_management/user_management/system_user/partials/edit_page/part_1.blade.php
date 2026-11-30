<div class="system-user-form-section">
    <div class="system-user-section-header">
        <div class="system-user-section-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        <div>
            <h3>Account & Access</h3>
            <p>Manage the user's role and login credentials.</p>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label for="role">
                Assign Role
                <span class="text-danger">*</span>
            </label>

            <select class="form-control @error('role') is-invalid @enderror" id="role" name="role">
                <option value="">Select Role</option>

                @foreach (Spatie\Permission\Models\Role::all() as $role)
                    <option value="{{ $role->name }}"
                        {{ old('role', $user->roles->first()?->name) == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>

            @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="username">
                Username
                <span class="text-danger">*</span>
            </label>

            <div class="system-user-input-wrapper">
                <i class="fas fa-at"></i>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                    name="username" value="{{ old('username', $user->username) }}" autocomplete="username"
                    placeholder="Enter username">
            </div>

            @error('username')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
