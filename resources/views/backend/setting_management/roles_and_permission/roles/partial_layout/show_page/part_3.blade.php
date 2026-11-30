 <div class="role-bottom-actions">
     <a href="{{ route('roles.index') }}" class="role-secondary-btn">
         <i class="fas fa-arrow-left"></i>
         <span>Back to Roles</span>
     </a>

     <a href="{{ route('roles.edit', $role->id) }}" class="role-edit-btn">
         <i class="fas fa-edit"></i>
         <span>Edit Role</span>
     </a>
 </div>
