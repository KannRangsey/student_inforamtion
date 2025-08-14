@extends('layouts.app')
@section('title', 'Students')

@section('content_header')
    <button class="btn btn-primary" data-toggle="modal" data-target="#addStudentModal">
        + Add Student
    </button>
@stop

@section('content')
<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">Student List</h3>
    </div>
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
                    <th>Nationality</th>
                    <th>Type</th>
                    <!-- <th>Email</th>
                    <th>Phone</th> -->
                    <!-- <th>Address</th> -->
                    <th>Enrollment</th>
                    <th>AcademicYear</th>
                    <th>Class</th>
                    <th>Time</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
             <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->NameKH }}</td>
                    <td>{{ $student->NameEN }}</td>
                    <td>{{ ucfirst($student->gender) }}</td>
                    <td>{{ optional($student->date_of_birth)->format('Y-m-d') }}</td>
                    <td>{{ $student->nationality->name ?? '-' }}</td>
                    <td>{{ $student->studentType->name ?? '-' }}</td>
                    <td>{{ optional($student->enrollment_date)->format('Y-m-d') }}</td>
                    <td>{{ $student->academicYear->year ?? '-' }}</td>
                    <td>{{ $student->program->name ?? '-' }}</td>
                    <td>{{ $student->time->time ?? '-' }}</td>
                    <td>
                        @if($student->image)
                            <img src="{{ asset('storage/' . $student->image) }}" alt="Student Image" width="50" height="50" style="object-fit: cover; border-radius: 4px;">
                        @else
                            No Image
                        @endif
                    </td>
                    <td>
                        <a href="javascript:void(0);" 
                            class="btn btn-sm btn-primary edit-student-btn" 
                            data-id="{{ $student->id }}" 
                            data-namekh="{{ $student->NameKH }}" 
                            data-nameen="{{ $student->NameEN }}" 
                            data-gender="{{ $student->gender }}" 
                            data-date-of-birth="{{ optional($student->date_of_birth)->format('Y-m-d') }}" 
                            data-nationality-id="{{ $student->nationality_id }}" 
                            data-student-type-id="{{ $student->student_type_id }}" 
                            data-enrollment-date="{{ optional($student->enrollment_date)->format('Y-m-d') }}" 
                            data-academic-year-id="{{ $student->academic_year_id }}" 
                            data-program-id="{{ $student->program_id }}" 
                            data-time-id="{{ $student->time_id }}" 
                            data-email="{{ $student->email }}" 
                            data-phone="{{ $student->phone }}" 
                            data-address="{{ $student->address }}"
                            data-image="{{ $student->image ? asset('storage/' . $student->image) : '' }}">
                            <i class="fas fa-edit"></i>
                        </a>


                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline delete-form"
                              onsubmit="return confirm('Are you sure you want to delete this student?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger action-btn">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="16" class="text-center">No students found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $students->links() }}
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1" role="dialog" aria-labelledby="addStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body row">
                    <div class="form-group col-md-6">
                        <label for="NameKH">Name (KH)</label>
                        <input type="text" name="NameKH" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="NameEN">Name (EN)</label>
                        <input type="text" name="NameEN" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="gender">Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="date_of_birth">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="nationality_id">Nationality</label>
                        <select name="nationality_id" class="form-control" required>
                            <option value="">-- Select Nationality --</option>
                            @foreach($nationalities as $nationality)
                                <option value="{{ $nationality->id }}">{{ $nationality->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="student_type_id">Student Type</label>
                        <select name="student_type_id" class="form-control" required>
                            <option value="">-- Select Student Type --</option>
                            @foreach($studenttypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="time_id">Times</label>
                        <select name="time_id" class="form-control" required>
                            <option value="">-- Select Times --</option>
                            @foreach($times as $time)
                                <option value="{{ $time->id }}">{{ $time->time }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="address">Address</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="enrollment_date">Enrollment Date</label>
                        <input type="date" name="enrollment_date" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="academic_year_id">Academic Year</label>
                        <select name="academic_year_id" class="form-control">
                            <option value="">-- Select Academic Year --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="program_id">Program</label>
                        <select name="program_id" class="form-control">
                            <option value="">-- Select Program --</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}">{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="image">Image</label>
                        <input type="file" name="image" class="form-control-file">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Student Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1" role="dialog" aria-labelledby="editStudentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="editStudentForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Student</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body row">                   
                   <input type="hidden" name="id" id="edit_id">
                    <div class="form-group col-md-6">
                        <label for="edit_namekh">Name (KH)</label>
                        <input type="text" name="NameKH" id="edit_namekh" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_nameen">Name (EN)</label>
                        <input type="text" name="NameEN" id="edit_nameen" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_gender">Gender</label>
                        <select name="gender" id="edit_gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_date_of_birth">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="edit_date_of_birth" class="form-control">
                    </div>

                    <div class="form-group col-md-6">
                        <label for="edit_nationality_id">Nationality</label>
                        <select name="nationality_id" id="edit_nationality_id" class="form-control">
                            <option value="">-- Select Nationality --</option>
                            @foreach($nationalities as $nationality)
                                <option value="{{ $nationality->id }}">{{ $nationality->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_student_type_id">Student Type</label>
                        <select name="student_type_id" id="edit_student_type_id" class="form-control">
                            <option value="">-- Select Student Type --</option>
                            @foreach($studenttypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_time_id">Times</label>
                        <select name="time_id" id="edit_time_id" class="form-control">
                            <option value="">-- Select Times --</option>
                            @foreach($times as $time)
                                <option value="{{ $time->id }}">{{ $time->time }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_email">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_phone">Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="form-control">
                    </div>
                    <div class="form-group col-md-12">
                        <label for="edit_address">Address</label>
                        <textarea name="address" id="edit_address" class="form-control"></textarea>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_enrollment_date">Enrollment Date</label>
                        <input type="date" name="enrollment_date" id="edit_enrollment_date" class="form-control">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_academic_year_id">Academic Year</label>
                        <select name="academic_year_id" id="edit_academic_year_id" class="form-control">
                            <option value="">-- Select Academic Year --</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->id }}">{{ $year->year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_program_id">Program</label>
                        <select name="program_id" id="edit_program_id" class="form-control">
                            <option value="">-- Select Program --</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->id }}">{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="edit_image">Image</label>
                        <input type="file" name="image" id="edit_image" class="form-control-file">
                        <div id="currentImagePreview" class="mt-2">
                            <img src="" alt="Current Image" width="60" height="60" style="object-fit: cover; border-radius: 4px; display: none;">
                        </div>
                    </div>
                </div>

                <div class="modal-footer col-md-12">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

@stop

@push('scripts')
<script>

    document.addEventListener('DOMContentLoaded', function () {
    const editForm = document.getElementById('editStudentForm');
    const editModal = $('#editStudentModal');
    document.querySelectorAll('.edit-student-btn').forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            document.getElementById('edit_id').value = id;
            editForm.action = `/students/${id}`;

            document.getElementById('edit_namekh').value = this.dataset.namekh;
            document.getElementById('edit_nameen').value = this.dataset.nameen;
            document.getElementById('edit_gender').value = this.dataset.gender;
            document.getElementById('edit_date_of_birth').value = this.dataset.dateOfBirth;
            document.getElementById('edit_nationality_id').value = this.dataset.nationalityId;
            document.getElementById('edit_student_type_id').value = this.dataset.studentTypeId;
            document.getElementById('edit_time_id').value = this.dataset.timeId;
            document.getElementById('edit_email').value = this.dataset.email;
            document.getElementById('edit_phone').value = this.dataset.phone;
            document.getElementById('edit_address').value = this.dataset.address;
            document.getElementById('edit_enrollment_date').value = this.dataset.enrollmentDate;
            document.getElementById('edit_academic_year_id').value = this.dataset.academicYearId;
            document.getElementById('edit_program_id').value = this.dataset.programId;

            const img = document.querySelector('#currentImagePreview img');
            if (this.dataset.image) {
                img.src = this.dataset.image;
                img.style.display = 'block';
            } else {
                img.style.display = 'none';
            }

            editModal.modal('show');
        });
    });
});

</script>
@endpush







