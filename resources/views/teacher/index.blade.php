@extends('layouts.app')

@section('title', 'Teachers')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addTeacherModal">
        + Add Teacher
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
                    <th>NameKH</th>
                    <th>NameEN</th>
                    <th>Gender</th>
                    <th>DOB</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Image</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->id }}</td>
                    <td>{{ $teacher->NameKH }}</td>
                    <td>{{ $teacher->NameEN }}</td>                   
                    <td>{{ ucfirst($teacher->gender) }}</td>
                    <td>{{ optional($teacher->dob)->format('Y-m-d') }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->phone }}</td>
                    <td>
                        @if($teacher->image)
                            <img src="{{ asset('storage/' . $teacher->image) }}" width="50" height="50" alt="image">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $teacher->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $teacher->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <a href="javascript:void(0);"
                           class="btn btn-sm btn-primary edit-teacher-btn"
                           data-id="{{ $teacher->id }}"
                           data-namekh="{{ $teacher->NameKH }}"
                           data-nameen="{{ $teacher->NameEN }}"
                           data-gender="{{ $teacher->gender }}"
                           data-dob="{{ optional($teacher->dob)->format('Y-m-d') }}"
                           data-email="{{ $teacher->email }}"
                           data-phone="{{ $teacher->phone }}"
                        >
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this teacher?');">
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
                    <td colspan="11" class="text-center">No teachers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Teacher -->
<div class="modal fade" id="addTeacherModal" tabindex="-1" role="dialog" aria-labelledby="addTeacherModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Teacher</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form fields -->
                <div class="form-group">
                    <label for="NameKH">Name (KH)</label>
                    <input type="text" name="NameKH" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="NameEN">Name (EN)</label>
                    <input type="text" name="NameEN" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="">-- Select Gender --</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="image">Profile Image</label>
                    <input type="file" name="image" class="form-control-file" accept="image/*" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Teacher</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Teacher -->
<div class="modal fade" id="editTeacherModal" tabindex="-1" role="dialog" aria-labelledby="editTeacherModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
    <form id="editTeacherForm" method="POST" class="modal-content">
        @csrf
        @method('PUT')
        <div class="modal-header">
            <h5 class="modal-title">Edit Teacher</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="editTeacherId">
            <div class="form-group">
                <label for="editNameKH">Name (KH)</label>
                <input type="text" name="NameKH" id="editNameKH" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editNameEN">Name (EN)</label>
                <input type="text" name="NameEN" id="editNameEN" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editGender">Gender</label>
                <select name="gender" id="editGender" class="form-control" required>
                    <option value="">-- Select Gender --</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="form-group">
                <label for="editDob">Date of Birth</label>
                <input type="date" name="dob" id="editDob" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editEmail">Email</label>
                <input type="email" name="email" id="editEmail" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editPhone">Phone</label>
                <input type="text" name="phone" id="editPhone" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
   </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editForm = document.getElementById('editTeacherForm');
        const editModal = $('#editTeacherModal');

        document.querySelectorAll('.edit-teacher-btn').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                document.getElementById('editTeacherId').value = id;
                document.getElementById('editNameKH').value = this.dataset.namekh;
                document.getElementById('editNameEN').value = this.dataset.nameen;
                document.getElementById('editGender').value = this.dataset.gender;
                document.getElementById('editDob').value = this.dataset.dob;
                document.getElementById('editEmail').value = this.dataset.email;
                document.getElementById('editPhone').value = this.dataset.phone;

                editForm.action = `/teachers/${id}`;
                editModal.modal('show');
            });
        });
    });
</script>
@endpush
