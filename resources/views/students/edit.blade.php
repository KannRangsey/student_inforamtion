<!-- resources/views/students/partials/edit_modal.blade.php -->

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
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
