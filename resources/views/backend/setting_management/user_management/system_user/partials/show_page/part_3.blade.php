 <div class="system-user-show-section">
     <div class="system-user-section-header">
         <div class="system-user-section-icon">
             <i class="fas fa-id-card"></i>
         </div>
         <div>
             <h3>Personal Information</h3>
             <p>Basic information associated with this account.</p>
         </div>
     </div>

     <div class="row">
         <div class="col-md-6">
             <div class="system-user-detail-item">
                 <span class="system-user-detail-label">
                     <i class="fas fa-user"></i>
                     Full Name
                 </span>
                 <span class="system-user-detail-value">
                     {{ $user->name ?? 'Not Provided' }}
                 </span>
             </div>
         </div>

         <div class="col-md-6">
             <div class="system-user-detail-item">
                 <span class="system-user-detail-label">
                     <i class="fas fa-envelope"></i>
                     Email Address
                 </span>
                 <span class="system-user-detail-value">
                     {{ $user->email ?? 'Not Provided' }}
                 </span>
             </div>
         </div>
     </div>
 </div>
