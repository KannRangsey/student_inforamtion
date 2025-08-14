@extends('layouts.app')

@section('title', 'Programs')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addProgramModal">
        + Add Class
    </button>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($programs as $program)
                <tr>
                    <td>{{ $program->id }}</td>
                    <td>{{ $program->name }}</td>
                    <td>{{ $program->description }}</td>
                    <td>{{ $program->duration }}</td>
                    <td>{{ $program->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $program->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <button type="button"
                            class="btn btn-sm btn-primary edit-program-btn"
                            data-id="{{ $program->id }}"
                            data-name="{{ $program->name }}"
                            data-description="{{ $program->description }}"
                            data-duration="{{ $program->duration }}">
                            <i class="fas fa-edit"></i>
                        </button>

                        <form action="{{ route('programs.destroy', $program->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this program?');">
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
                    <td colspan="7" class="text-center">No programs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $programs->links() }}
    </div>
</div>

<!-- Add Program Modal -->
<div class="modal fade" id="addProgramModal" tabindex="-1" role="dialog" aria-labelledby="addProgramModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('programs.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Class</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="name">Class Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="description">Class Description</label>
                    <input type="text" name="description" id="description" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="duration">Class Duration</label>
                    <input type="text" name="duration" id="duration" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Class</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Program Modal -->
<div class="modal fade" id="editProgramModal" tabindex="-1" role="dialog" aria-labelledby="editProgramModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editProgramForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Class</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="editName">Class Name</label>
                    <input type="text" name="name" id="editName" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editDescription">Class Description</label>
                    <textarea name="description" id="editDescription" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="editDuration">Duration</label>
                    <input type="text" name="duration" id="editDuration" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Program</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editProgramForm');
        const editModal = $('#editProgramModal');

        document.querySelectorAll('.edit-program-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const description = this.dataset.description;
                const duration = this.dataset.duration;

                document.getElementById('editName').value = name;
                document.getElementById('editDescription').value = description;
                document.getElementById('editDuration').value = duration;

                editForm.action = `/programs/${id}`;
                editModal.modal('show');
            });
        });
    });
</script>
@endpush
