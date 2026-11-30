<div class="profile-page-header">
    <div>
        <div class="d-flex align-items-center mb-1">
            <div class="profile-header-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <div>
                <h1 class="mb-0 font-weight-bold">My Profile</h1>
                <small class="text-muted">Manage your account information and profile details</small>
            </div>
        </div>
    </div>

    <a id="editProfileBtn" data-profile-url="{{ route('system_users.user_profile_edit') }}"
        class="btn btn-warning profile-edit-btn">
        <i class="fas fa-edit mr-1"></i>
        Edit Profile
    </a>
</div>
