<div class="permission-header-card">
    <div class="permission-header-content">
        <div class="permission-header-icon">
            <i class="fas fa-key"></i>
        </div>

        <div class="permission-header-text">
            <h4>Assigned Permissions</h4>
            <p>Permissions currently assigned to this role.</p>
        </div>
    </div>

    <div class="permission-total-badge">
        <i class="fas fa-lock"></i>
        <span>{{ $role->permissions->count() }} Permissions</span>
    </div>
</div>
