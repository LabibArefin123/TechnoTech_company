 <div class="d-flex justify-content-between align-items-center">
     <h1>Permissions List</h1>
     @if (auth()->user()->hasRole('admin'))
         <button type="button" id="delete-selected" class="btn btn-danger btn-sm">
             <i class="fas fa-trash-alt me-1"></i>
             Delete Selected
         </button>
     @endif
 </div>
