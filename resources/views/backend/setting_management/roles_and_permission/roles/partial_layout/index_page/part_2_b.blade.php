 <div class="role-table-body">
     <div class="table-responsive">
         <table id="dataTables" class="table role-table">
             <thead>
                 <tr>
                     <th>SL</th>
                     <th>Role Name</th>
                     <th>Permissions</th>
                     <th class="role-action-column">Action</th>
                 </tr>
             </thead>

             <tbody>
                 @foreach ($roles as $role)
                     <tr>
                         <td>
                             <span class="role-sl">
                                 {{ $loop->iteration }}
                             </span>
                         </td>

                         <td>
                             <div class="role-name-wrapper">
                                 <div class="role-name-icon">
                                     <i class="fas fa-user-shield"></i>
                                 </div>

                                 <div>
                                     <span class="role-name">
                                         {{ $role->name }}
                                     </span>

                                     <small>
                                         System access role
                                     </small>
                                 </div>
                             </div>
                         </td>

                         <td>
                             <span class="permission-count">
                                 <i class="fas fa-key"></i>

                                 {{ $role->permissions->count() }}

                                 permission{{ $role->permissions->count() !== 1 ? 's' : '' }}
                             </span>
                         </td>

                         <td>
                             <div class="role-action-buttons">

                                 <a href="{{ route('roles.show', $role->id) }}" class="role-action-btn role-view-btn"
                                     title="View Role">
                                     <i class="fas fa-eye"></i>
                                     <span>View</span>
                                 </a>

                                 <a href="{{ route('roles.edit', $role->id) }}" class="role-action-btn role-edit-btn"
                                     title="Edit Role">
                                     <i class="fas fa-edit"></i>
                                     <span>Edit</span>
                                 </a>

                                 <form action="{{ route('roles.destroy', $role->id) }}" method="POST"
                                     class="role-delete-form"
                                     onsubmit="return confirm('Are you sure you want to delete this role?');">
                                     @csrf
                                     @method('DELETE')

                                     <button type="submit" class="role-action-btn role-delete-btn" title="Delete Role">
                                         <i class="fas fa-trash-alt"></i>
                                         <span>Delete</span>
                                     </button>
                                 </form>

                             </div>
                         </td>
                     </tr>
                 @endforeach
             </tbody>
         </table>
     </div>
 </div>
