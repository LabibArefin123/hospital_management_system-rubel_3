 <div class="system-user-show-profile">
     <div class="system-user-show-avatar">
         @if ($user->hasRole('doctor') && $user->doctor && $user->doctor->image)
             <img src="{{ asset($user->doctor->image) }}" alt="{{ $user->name }}">
         @elseif ($user->profile_picture)
             <img src="{{ asset($user->profile_picture) }}" alt="{{ $user->name }}">
         @else
             <img src="{{ asset('uploads/images/default.jpg') }}" alt="{{ $user->name }}">
         @endif
     </div>

     <div class="system-user-show-profile-info">
         <h2>{{ $user->name }}</h2>

         <div class="system-user-show-meta">
             <span>
                 <i class="fas fa-at"></i>
                 {{ $user->username ?? 'No Username' }}
             </span>

             <span>
                 <i class="fas fa-envelope"></i>
                 {{ $user->email ?? 'No Email' }}
             </span>
         </div>

         <div class="system-user-show-roles">
             @forelse ($user->getRoleNames() as $role)
                 <span class="system-user-show-role">
                     <i class="fas fa-user-shield"></i>
                     {{ ucfirst($role) }}
                 </span>
             @empty
                 <span class="system-user-show-role system-user-show-role-muted">
                     Not Assigned
                 </span>
             @endforelse
         </div>
     </div>

     <div class="system-user-show-profile-action">
         <a href="{{ route('system_users.edit', $user->id) }}" class="btn btn-warning system-user-show-edit-btn">
             <i class="fas fa-edit mr-1"></i>
             Edit User
         </a>
     </div>
 </div>
