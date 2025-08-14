@extends('layouts.app')

@section('title', 'Academic Years')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addAcademicYearModal">
        + Add Academic Year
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
                    <th>Year</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($academicYears as $academicYear)
                <tr>
                    <td>{{ $academicYear->id }}</td>
                    <td>{{ $academicYear->year }}</td>
                    <td>
                        <span class="badge badge-{{ $academicYear->status ? 'success' : 'danger' }}">
                            {{ $academicYear->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $academicYear->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $academicYear->updated_at->format('Y-m-d H:i') }}</td>
                    <td>                        
                        <a href="javascript:void(0);"
                           class="btn btn-sm btn-primary edit-academic-year-btn"
                           data-id="{{ $academicYear->id }}"
                           data-year="{{ $academicYear->year }}"
                           data-status="{{ $academicYear->status }}">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('academicyear.destroy', $academicYear->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this academic year?');">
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
                    <td colspan="6" class="text-center">No academic years found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $academicYears->links() }}
    </div>
</div>

<!-- Modal: Add Academic Year -->
<div class="modal fade" id="addAcademicYearModal" tabindex="-1" role="dialog" aria-labelledby="addAcademicYearModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('academicyear.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Academic Year</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="year">Academic Year</label>
                    <input type="text" name="year" id="year" class="form-control" placeholder="e.g., 2024-2025" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="status" name="status" value="1" checked>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Academic Year</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Academic Year -->
<div class="modal fade" id="editAcademicYearModal" tabindex="-1" role="dialog" aria-labelledby="editAcademicYearModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="editAcademicYearForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Academic Year</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="editAcademicYearId" name="id">
                <div class="form-group">
                    <label for="editYear">Academic Year</label>
                    <input type="text" name="year" id="editYear" class="form-control" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="editStatus" name="status" value="1">
                    <label class="form-check-label" for="editStatus">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Academic Year</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editAcademicYearForm');
        const editModal = $('#editAcademicYearModal');

        document.querySelectorAll('.edit-academic-year-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const year = this.getAttribute('data-year');
                const status = this.getAttribute('data-status') === '1';

                document.getElementById('editAcademicYearId').value = id;
                document.getElementById('editYear').value = year;
                document.getElementById('editStatus').checked = status;

                editForm.action = `academicyear/${id}`; // Adjust path if using prefix (e.g., /admin/academicyear/)
                editModal.modal('show');
            });
        });
    });
</script>
@endpush
