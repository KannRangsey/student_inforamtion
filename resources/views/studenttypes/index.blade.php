@extends('layouts.app')

@section('title', 'Student Types')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addStudenttypeModal">
        + Add Student Type
    </button>
@stop

@section('content')
<div class="card mt-3">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($studenttypes as $studenttype)
                <tr>
                    <td>{{ $studenttype->id }}</td>
                    <td>{{ $studenttype->name }}</td>
                    <td>
                        <a href="javascript:void(0);"
                           class="btn btn-sm btn-primary edit-studenttype-btn"
                           data-id="{{ $studenttype->id }}"
                           data-name="{{ $studenttype->name }}"
                           data-status="{{ $studenttype->status }}">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('studenttypes.destroy', $studenttype->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this student type?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">No student types found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $studenttypes->links() }}
    </div>
</div>

<!-- Modal: Add Student Type -->
<div class="modal fade" id="addStudenttypeModal" tabindex="-1" role="dialog" aria-labelledby="addStudenttypeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('studenttypes.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Student Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="status" name="status" value="1" checked>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Student Type</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Student Type -->
<div class="modal fade" id="editStudenttypeModal" tabindex="-1" role="dialog" aria-labelledby="editStudenttypeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editStudenttypeForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Student Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editStudenttypeId">
                <div class="form-group">
                    <label for="editName">Name</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="editStatus" name="status" value="1">
                    <label class="form-check-label" for="editStatus">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Student Type</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editStudenttypeForm');
        const editModal = $('#editStudenttypeModal');

        document.querySelectorAll('.edit-studenttype-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const status = this.dataset.status === '1';

                document.getElementById('editName').value = name;
                document.getElementById('editStatus').checked = status;

                // Set form action dynamically
                editForm.action = `/studenttypes/${id}`;

                // Show modal
                editModal.modal('show');
            });
        });
    });
</script>
@endpush
