 <div class="permission-show-header">
     <div class="permission-show-header-content">
         <div class="permission-show-header-icon">
             <i class="fas fa-key"></i>
         </div>

         <div class="permission-show-header-text">
             <h1>Permission Details</h1>
             <p> View permission information, guard settings, and assigned roles. </p>

             <div class="permission-show-breadcrumb">
                 <span>
                     <i class="fas fa-home"></i>
                     Dashboard
                 </span>

                 <i class="fas fa-chevron-right"></i>
                 <span>Setting Management</span>
                 <i class="fas fa-chevron-right"></i>
                 <span>Roles & Permissions</span>
                 <i class="fas fa-chevron-right"></i>
                 <a href="{{ route('permissions.index') }}">Permissions </a>
                 <i class="fas fa-chevron-right"></i>
                 <strong>Details</strong>
             </div>
         </div>
     </div>

     <div class="permission-show-header-actions">
         <a href="{{ route('permissions.index') }}" class="permission-show-back-btn">
             <i class="fas fa-arrow-left"></i>
             <span>Back to Permissions</span>
         </a>

         <a href="{{ route('permissions.edit', $permission->id) }}" class="permission-show-edit-btn">
             <i class="fas fa-edit"></i>
             <span>Edit Permission</span>
         </a>
     </div>
 </div>
