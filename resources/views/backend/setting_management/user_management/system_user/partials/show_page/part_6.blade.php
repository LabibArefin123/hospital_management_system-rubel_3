  <div class="system-user-show-footer">
      <a href="{{ route('system_users.index') }}" class="btn btn-light system-user-cancel-btn">
          <i class="fas fa-arrow-left mr-1"></i>
          Back to Users
      </a>

      <a href="{{ route('system_users.edit', $user->id) }}" class="btn btn-primary system-user-submit-btn">
          <i class="fas fa-edit mr-1"></i>
          Edit User
      </a>
  </div>
