<div class="permission-roles-card">
    <div class="permission-roles-card-header">
        <div class="permission-roles-heading-icon">
            <i class="fas fa-users-cog"></i>
        </div>

        <div>
            <h5>Assigned Roles</h5>
            <p>Roles that currently have this permission.</p>
        </div>
    </div>

    <div class="permission-roles-card-body">
        <div class="permission-role-count">
            <span>Total Assigned Roles</span>
            <strong>{{ $permission->roles->count() }}</strong>
        </div>

        @forelse ($permission->roles as $role)
            <div class="permission-role-item">
                <div class="permission-role-icon">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div class="permission-role-content">
                    <strong>{{ $role->name }}</strong>
                    <small>Role ID: #{{ $role->id }}</small>
                </div>

                <span class="permission-role-badge">Assigned </span>
            </div>
        @empty
            <div class="permission-no-roles">
                <div class="permission-no-roles-icon">
                    <i class="fas fa-user-slash"></i>
                </div>

                <h6>No Roles Assigned</h6>
                <p> This permission has not been assigned to any roles yet. </p>
            </div>
        @endforelse
    </div>
</div>
