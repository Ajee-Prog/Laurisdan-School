<div class="card mt-4">

    <div class="card-header bg-primary text-white">
        Student Report Details
    </div>

    <div class="card-body">

        <form action="{{ route('admin.students.updateReportDetails', $student->id) }}"
              method="POST">

            @csrf

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Time School Opened</label>
                    <input type="number"
                           name="school_open"
                           class="form-control"
                           value="{{ old('school_open', $student->school_open) }}"
                           min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Time Student Present</label>
                    <input type="number"
                           name="student_present"
                           class="form-control"
                           value="{{ old('student_present', $student->student_present) }}"
                           min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Time Student Absent</label>
                    <input type="number"
                           name="student_absent"
                           class="form-control"
                           value="{{ old('student_absent', $student->student_absent) }}"
                           min="0">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Weight</label>
                    <input type="text"
                           name="weight"
                           class="form-control"
                           value="{{ old('weight', $student->weight) }}"
                           placeholder="Example: 54KG">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Height</label>
                    <input type="text"
                           name="height"
                           class="form-control"
                           value="{{ old('height', $student->height) }}"
                           placeholder="Example: 5FT 3INCH">
                </div>

            </div>

            <button type="submit" class="btn btn-success">
                Save Report Details
            </button>

        </form>

    </div>

</div>
