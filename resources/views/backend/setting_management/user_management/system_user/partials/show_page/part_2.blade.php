 <div class="system-user-show-section">
     <div class="system-user-section-header">
         <div class="system-user-section-icon">
             <i class="fas fa-user-shield"></i>
         </div>
         <div>
             <h3>Account & Access</h3>
             <p>Login and permission information for this user.</p>
         </div>
     </div>

     <div class="row">
         <div class="col-md-6">
             <div class="system-user-detail-item">
                 <span class="system-user-detail-label">
                     <i class="fas fa-user-tag"></i>
                     User Role
                 </span>
                 <span class="system-user-detail-value">
                     @forelse ($user->getRoleNames() as $role)
                         <span class="system-user-detail-role">
                             {{ ucfirst($role) }}
                         </span>
                     @empty
                         <span class="text-muted">Not Assigned</span>
                     @endforelse
                 </span>
             </div>
         </div>

         <div class="col-md-6">
             <div class="system-user-detail-item">
                 <span class="system-user-detail-label">
                     <i class="fas fa-at"></i>
                     Username
                 </span>
                 <span class="system-user-detail-value">
                     {{ $user->username ?? 'Not Provided' }}
                 </span>
             </div>
         </div>
     </div>
 </div>
