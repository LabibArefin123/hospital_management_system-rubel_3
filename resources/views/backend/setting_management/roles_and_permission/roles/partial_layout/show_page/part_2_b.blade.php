 <div class="permission-manager-body">
     @forelse($groupedPermissions as $group => $permissions)
         <div class="permission-group">
             <div class="permission-group-header">
                 <div class="permission-group-title">
                     <div class="permission-group-icon">
                         <i class="fas fa-folder-open"></i>
                     </div>

                     <div>
                         <h5>{{ ucfirst($group) }}</h5>
                         <p>
                             {{ $permissions->count() }}
                             permission{{ $permissions->count() !== 1 ? 's' : '' }}
                             assigned
                         </p>
                     </div>
                 </div>

                 <span class="permission-group-count">
                     {{ $permissions->count() }}
                 </span>
             </div>

             <div class="row">
                 @foreach ($permissions as $permission)
                     <div class="col-xl-4 col-lg-6 mb-3">
                         <div class="permission-box">
                             <div class="permission-box-icon">
                                 <i class="fas fa-check"></i>
                             </div>

                             <div class="permission-box-content">
                                 <span>
                                     {{ $permission->name }}
                                 </span>

                                 <small>
                                     Permission granted
                                 </small>
                             </div>
                         </div>
                     </div>
                 @endforeach
             </div>

             @if (!$loop->last)
                 <hr class="permission-group-divider">
             @endif

         </div>

     @empty

         <div class="permission-empty-state">
             <div class="permission-empty-icon">
                 <i class="fas fa-key"></i>
             </div>

             <h5>No Permissions Assigned</h5>

             <p>
                 This role does not currently have any permissions.
             </p>

             <a href="{{ route('roles.edit', $role->id) }}" class="permission-empty-btn">
                 <i class="fas fa-edit"></i>
                 <span>Manage Permissions</span>
             </a>
         </div>

     @endforelse

 </div>
