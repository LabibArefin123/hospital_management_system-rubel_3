   <div class="permission-show-card">
       <div class="permission-show-card-header">
           <div class="permission-show-card-heading">
               <div class="permission-card-icon">
                   <i class="fas fa-info-circle"></i>
               </div>

               <div>
                   <h5>Permission Information</h5>
                   <p>Details of the selected system permission.</p>
               </div>
           </div>

           <span class="permission-record-id">
               #{{ $permission->id }}
           </span>
       </div>

       <div class="permission-show-card-body">

           {{-- Permission Name --}}
           <div class="permission-detail-item">

               <div class="permission-detail-icon">
                   <i class="fas fa-lock"></i>
               </div>

               <div class="permission-detail-content">
                   <label>Permission Name</label>

                   <div class="permission-detail-value">
                       {{ $permission->name }}
                   </div>

                   <small>Unique permission name used throughout the application.</small>
               </div>

           </div>

           {{-- Guard Name --}}
           <div class="permission-detail-item">
               <div class="permission-detail-icon guard-detail-icon">
                   <i class="fas fa-shield-alt"></i>
               </div>

               <div class="permission-detail-content">
                   <label>Guard Name</label>

                   <div class="permission-detail-value">
                       <span class="permission-guard-badge">
                           {{ $permission->guard_name }}
                       </span>
                   </div>

                   <small>Authentication guard associated with this permission.</small>
               </div>
           </div>

           {{-- Permission Group --}}
           <div class="permission-detail-item">
               <div class="permission-detail-icon group-detail-icon">
                   <i class="fas fa-layer-group"></i>
               </div>

               <div class="permission-detail-content">
                   <label>Permission Group</label>

                   <div class="permission-detail-value">
                       {{ $permission->group ?: 'Ungrouped' }}
                   </div>

                   <small>Functional category of this permission.</small>
               </div>
           </div>

           {{-- Permission ID --}}
           <div class="permission-detail-item">
               <div class="permission-detail-icon id-detail-icon">
                   <i class="fas fa-fingerprint"></i>
               </div>

               <div class="permission-detail-content">
                   <label>Permission ID</label>

                   <div class="permission-detail-value">
                       #{{ $permission->id }}
                   </div>

                   <small>Database identifier of this permission.</small>
               </div>
           </div>

           {{-- Created At --}}
           <div class="permission-detail-item">
               <div class="permission-detail-icon date-detail-icon">
                   <i class="fas fa-calendar-plus"></i>
               </div>

               <div class="permission-detail-content">
                   <label>Created At</label>

                   <div class="permission-detail-value">
                       {{ $permission->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                   </div>

                   <small>Permission creation date and time.</small>
               </div>
           </div>

           {{-- Updated At --}}
           <div class="permission-detail-item">

               <div class="permission-detail-icon update-detail-icon">
                   <i class="fas fa-clock"></i>
               </div>

               <div class="permission-detail-content">
                   <label>Last Updated</label>

                   <div class="permission-detail-value">
                       {{ $permission->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                   </div>

                   <small>Most recent permission modification.</small>
               </div>
           </div>
       </div>
   </div>
