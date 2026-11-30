 <div class="permission-show-overview">
     {{-- Permission ID --}}
     <div class="permission-overview-card">
         <div class="permission-overview-icon">
             <i class="fas fa-fingerprint"></i>
         </div>

         <div class="permission-overview-content">
             <span>Permission ID</span>
             <h3>#{{ $permission->id }}</h3>
             <small>Unique permission identifier</small>
         </div>
     </div>

     {{-- Guard --}}
     <div class="permission-overview-card">

         <div class="permission-overview-icon permission-guard-icon">
             <i class="fas fa-shield-alt"></i>
         </div>

         <div class="permission-overview-content">
             <span>Guard</span>
             <h3>{{ $permission->guard_name }}</h3>
             <small>Authentication guard</small>
         </div>

     </div>

     {{-- Assigned Roles --}}
     <div class="permission-overview-card">
         <div class="permission-overview-icon permission-roles-icon">
             <i class="fas fa-user-shield"></i>
         </div>

         <div class="permission-overview-content">
             <span>Assigned Roles</span>
             <h3>{{ $permission->roles->count() }}</h3>
             <small>Roles using this permission</small>
         </div>
     </div>
 </div>
