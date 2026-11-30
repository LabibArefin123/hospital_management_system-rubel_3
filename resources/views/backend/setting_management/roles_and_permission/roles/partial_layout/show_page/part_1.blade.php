 <div class="role-info-card">
     <div class="role-card-header">
         <div class="role-card-icon">
             <i class="fas fa-id-badge"></i>
         </div>

         <div>
             <h4>Role Information</h4>
             <p>Basic information about this system role.</p>
         </div>
     </div>

     <div class="role-card-body">
         <div class="row">
             <div class="col-md-6">
                 <div class="role-field">
                     <label for="roleName">Role Name</label>

                     <div class="role-input-wrapper">
                         <i class="fas fa-shield-alt"></i>

                         <input type="text" id="roleName" class="role-input" value="{{ $role->name }}" readonly>
                     </div>
                 </div>
             </div>

             <div class="col-md-6">
                 <div class="role-field">
                     <label for="permissionCount">Total Permissions</label>

                     <div class="role-input-wrapper">
                         <i class="fas fa-key"></i>

                         <input type="text" id="permissionCount" class="role-input"
                             value="{{ $role->permissions->count() }}" readonly>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
