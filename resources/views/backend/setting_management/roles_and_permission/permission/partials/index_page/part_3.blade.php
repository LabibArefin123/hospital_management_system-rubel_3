<div class="permission-table-card">
    <div class="permission-table-header">
        <div class="permission-table-heading">
            <div class="permission-table-icon">
                <i class="fas fa-list"></i>
            </div>

            <div>
                <h5>All Permissions</h5>
                <p>View and manage available system permissions.</p>
            </div>
        </div>

        <div class="permission-table-total">
            <span id="permissionTableTotal">
                {{ $permissions->count() }}
            </span>
            <span>Permissions</span>
        </div>
    </div>

    <div class="permission-table-wrapper">
        <table id="dataTables" class="table permission-table">
            <thead>
                <tr>
                    <th class="permission-checkbox-column">
                        <div class="permission-select-all-wrapper">
                            <input type="checkbox" id="select-all" class="permission-checkbox"
                                title="Select all permissions">

                            <label for="select-all"></label>
                        </div>
                    </th>

                    <th class="permission-sl-column">
                        SL
                    </th>

                    <th>
                        Permission Name
                    </th>

                    <th class="text-center">
                        Guard
                    </th>

                    <th class="text-center permission-action-column">
                        Action
                    </th>
                </tr>
            </thead>

            <tbody>
                @foreach ($permissions as $permission)
                    <tr>
                        <td class="text-center">
                            <div class="permission-row-checkbox-wrapper">
                                <input type="checkbox" class="row-checkbox permission-checkbox"
                                    value="{{ $permission->id }}" id="permission-{{ $permission->id }}">

                                <label for="permission-{{ $permission->id }}"></label>
                            </div>
                        </td>

                        <td>
                            <span class="permission-sl">
                                {{ $loop->iteration }}
                            </span>
                        </td>

                        <td>
                            <div class="permission-name-cell">
                                <div class="permission-name-icon">
                                    <i class="fas fa-key"></i>
                                </div>

                                <span>
                                    {{ $permission->name }}
                                </span>
                            </div>
                        </td>

                        <td class="text-center">
                            <span class="permission-guard-badge">
                                <i class="fas fa-shield-alt"></i>
                                {{ $permission->guard_name }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="permission-action-buttons">
                                <a href="{{ route('permissions.edit', $permission->id) }}"
                                    class="btn btn-sm permission-edit-btn">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>
                                <a href="{{ route('permissions.show', $permission->id) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>
                                <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST"
                                    class="permission-delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Are you sure you want to delete this permission?')"
                                        type="submit" class="btn btn-sm permission-delete-btn">
                                        <i class="fas fa-trash"></i>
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
