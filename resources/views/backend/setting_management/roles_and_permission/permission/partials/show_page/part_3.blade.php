<div class="permission-show-footer">
    <a href="{{ route('permissions.index') }}" class="permission-show-cancel-btn">
        <i class="fas fa-arrow-left"></i>
        <span>Back to Permissions</span>
    </a>

    <a href="{{ route('permissions.edit', $permission->id) }}" class="permission-show-update-btn">
        <i class="fas fa-edit"></i>
        <span>Edit Permission</span>
    </a>
</div>
