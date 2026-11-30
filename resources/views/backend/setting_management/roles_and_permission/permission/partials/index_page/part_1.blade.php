<div class="permission-summary-card">
    <div class="permission-summary-left">
        <div class="permission-summary-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <div class="permission-summary-content">
            <span class="permission-summary-label">
                Permission Selection
            </span>

            <div class="permission-summary-count">
                <span id="selectedPermissionCount">0</span>
                <span>selected</span>
                <span class="permission-summary-separator">of</span>
                <span id="totalPermissionCount">{{ $permissions->count() }}</span>
                <span>permissions</span>
            </div>
        </div>
    </div>

    <div class="permission-summary-status" id="permissionSelectionStatus">
        <i class="fas fa-check-circle"></i>
        <span>No permissions selected</span>
    </div>
</div>
