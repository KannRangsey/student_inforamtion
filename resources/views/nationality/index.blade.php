@extends('layouts.app')

@section('title', 'Nationality')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addNationalityModal">
        + Add Nationality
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
                @forelse ($Nationalitys as $Nationality)
                <tr>
                    <td>{{ $Nationality->id }}</td>
                    <td>{{ $Nationality->name }}</td>
                    <td>
                        <a href="javascript:void(0);"
                           class="btn btn-sm btn-primary edit-Nationality-btn"
                           data-id="{{ $Nationality->id }}"
                           data-name="{{ $Nationality->name }}"
                           data-status="{{ $Nationality->status }}">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('nationality.destroy', $Nationality->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this Nationality?');">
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
                    <td colspan="3" class="text-center">No nationality found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $Nationalitys->links() }}
    </div>
</div>

<!-- Modal: Add Nationality -->
<div class="modal fade" id="addNationalityModal" tabindex="-1" role="dialog" aria-labelledby="addNationalityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('nationality.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Nationality</h5>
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
                <button type="submit" class="btn btn-primary">Save Nationality</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Nationality -->
<div class="modal fade" id="editNationalityModal" tabindex="-1" role="dialog" aria-labelledby="editNationalityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editNationalityForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Nationality</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editNationalityId">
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
                <button type="submit" class="btn btn-primary">Update Nationality</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editNationalityForm');
        const editModal = $('#editNationalityModal');

        document.querySelectorAll('.edit-Nationality-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;
                const status = this.dataset.status === '1';

                document.getElementById('editName').value = name;
                document.getElementById('editStatus').checked = status;

                // Set form action dynamically
                editForm.action = `/nationality/${id}`;

                // Show modal
                editModal.modal('show');
            });
        });
    });
</script>
@endpush
