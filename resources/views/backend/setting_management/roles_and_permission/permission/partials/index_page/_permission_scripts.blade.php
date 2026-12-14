{{-- ==========================================
    Permission Scripts & Dependencies
========================================== --}}

{{-- Toastr CSS --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">


{{-- ==========================================
    Existing Permissions Data
========================================== --}}

<script>
    window.existingPermissions = @json(\Spatie\Permission\Models\Permission::pluck('name'));

    window.permissionBulkDeleteUrl = @json(route('permissions.deleteSelected'));

    window.permissionCsrfToken = @json(csrf_token());
</script>


{{-- ==========================================
    Toastr JS
========================================== --}}

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


{{-- ==========================================
    Permission Generator Modules
========================================== --}}

<script src="{{ asset('js/backend/setting_management/permission/create_page/generator-core.js') }}"></script>

<script src="{{ asset('js/backend/setting_management/permission/create_page/generator-save.js') }}"></script>

<script src="{{ asset('js/backend/setting_management/permission/create_page/generator-ui.js') }}"></script>


{{-- ==========================================
    Permission Table Modules
========================================== --}}

<script src="{{ asset('js/backend/setting_management/permission/index_page/permission-table-selection.js') }}"></script>

<script src="{{ asset('js/backend/setting_management/permission/index_page/permission-bulk-delete.js') }}"></script>
