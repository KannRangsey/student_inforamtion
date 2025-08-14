@extends('layouts.app')

@section('title', 'Times')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addtimeModal">
        + Add Time
    </button>
@stop

@section('content')
<div class="card mt-3">
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($times as $time)
                <tr>
                    <td>{{ $time->id }}</td>
                    <td>{{ $time->time }}</td>
                    <td>
                        <span class="badge badge-{{ $time->status ? 'success' : 'danger' }}">
                            {{ $time->status ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>{{ $time->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $time->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="javascript:void(0);" class="btn btn-sm btn-primary edit-time-btn"
                           data-id="{{ $time->id }}"
                           data-time="{{ $time->time }}"
                           data-status="{{ $time->status }}">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('Times.destroy', $time->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this time?');">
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
                    <td colspan="6" class="text-center">No times found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center">
            {{ $times->links() }}
        </div>
    </div>
</div>

<!-- Modal: Add Time -->
<div class="modal fade" id="addtimeModal" tabindex="-1" role="dialog" aria-labelledby="addtimeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('Times.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Time</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="time">Time</label>
                    <input type="text" name="time" id="time" class="form-control" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="status" name="status" value="1" checked>
                    <label class="form-check-label" for="status">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Time</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Time -->
<div class="modal fade" id="edittimeModal" tabindex="-1" role="dialog" aria-labelledby="edittimeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="edittimeForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title">Edit Time</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edittimeId">
                <div class="form-group">
                    <label for="editTime">Time</label>
                    <input type="text" name="time" id="editTime" class="form-control" required>
                </div>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="editStatus" name="status" value="1">
                    <label class="form-check-label" for="editStatus">Active</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update Time</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('edittimeForm');
        const editModal = $('#edittimeModal');

        document.querySelectorAll('.edit-time-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const time = this.getAttribute('data-time');
                const status = this.getAttribute('data-status') === '1';

                document.getElementById('edittimeId').value = id;
                document.getElementById('editTime').value = time;
                document.getElementById('editStatus').checked = status;

                editForm.action = `/Times/${id}`;
                editModal.modal('show');
            });
        });
    });
</script>
@endpush
