 <div class="system-user-header">
     <div class="system-user-header-content">
         <div class="system-user-title-wrapper">
             <div class="system-user-icon">
                 <i class="fas fa-users-cog"></i>
             </div>

             <div>
                 <h1 class="system-user-title">System Users</h1>
                 <p class="system-user-subtitle">
                     Manage system accounts, doctors and patient users.
                 </p>
             </div>
         </div>

         <div class="system-user-header-actions">

             <button type="button" class="btn btn-primary system-user-action-btn" data-bs-toggle="modal"
                 data-bs-target="#patientUserModal">

                 <i class="fas fa-user-plus"></i>
                 <span>Add Patient User</span>
             </button>

             <a href="{{ route('system_users.create') }}" class="btn btn-success system-user-action-btn">

                 <i class="fas fa-user-cog"></i>
                 <span>Add System User</span>
             </a>
         </div>
     </div>
 </div>
