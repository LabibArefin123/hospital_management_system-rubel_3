<div class="system-user-show-section system-user-show-security">
    <div class="system-user-section-header">
        <div class="system-user-section-icon">
            <i class="fas fa-lock"></i>
        </div>
        <div>
            <h3>Account Security</h3>
            <p>Password information and account security.</p>
        </div>
    </div>

    <div class="system-user-security-notice">
        <div class="system-user-security-notice-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <div>
            <strong>Password Protected</strong>
            <p>
                The user's password is securely managed by the system.
                For security reasons, passwords are not displayed on this page.
            </p>
        </div>
    </div>

    @if (auth()->user()->hasRole('admin'))
        <div class="system-user-security-action">
            <button type="button" class="btn btn-danger system-user-change-password-btn"
                data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}"
                data-user-email="{{ $user->email ?? '' }}"
                data-user-role="{{ $user->roles->pluck('name')->join(', ') }}"
                data-user-picture="{{ $user->hasRole('doctor') && $user->doctor && $user->doctor->image ? asset($user->doctor->image) : ($user->profile_picture ? asset($user->profile_picture) : asset('uploads/images/default.jpg')) }}"
                data-password-url="{{ url('system_users/' . $user->id . '/change-password') }}"
                data-default-picture="{{ asset('uploads/images/default.jpg') }}" data-bs-toggle="modal"
                data-bs-target="#changePasswordModal">

                <i class="fas fa-key mr-1"></i>
                Change Password
            </button>
        </div>
    @endif
</div>
