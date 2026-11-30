 <div class="permission-page-header">
     <div class="permission-page-header-content">
         <div class="permission-page-title-wrapper">
             <div class="permission-page-icon">
                 <i class="fas fa-key"></i>
             </div>
             <div>
                 <h1 class="permission-page-title">Permissions</h1>
                 <p class="permission-page-subtitle">
                     Manage system permissions and access controls.
                 </p>
             </div>
         </div>

         @if (auth()->user()->hasRole('admin'))
             <button type="button" id="delete-selected" class="permission-delete-selected-btn" title="Delete Selected"
                 style="display: none;">
                 <i class="fas fa-trash-alt"></i>
                 <span>Delete Selected</span>
             </button>
         @endif
     </div>
 </div>
