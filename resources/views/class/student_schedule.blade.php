@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Success/Error Messages -->
        @if (session('success'))
            <script>
                toastr.success("{{ session('success') }}");
            </script>
        @endif
        @if (session('error'))
            <script>
                toastr.error("{{ session('error') }}");
            </script>
        @endif

        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Student Schedule</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Select Student Schedule Form -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="mb-4">Assign Student Schedule</h4>
                <form id="studentScheduleForm" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <!-- Class Selection -->
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Class:</label>
                            <select name="class_id" id="class_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Section Selection -->
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Section:</label>
                            <select name="section_id" id="section_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Section</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="student_id" class="form-label">Select Student</label>
                            <select name="student_id" id="student_id" class="form-select" required>
                                <option value="" disabled selected>Select Student</option>
                                @foreach ($students as $student)
                                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                                @endforeach
                            </select>
                        </div>


                        <div class="col-md-6">
                            <label for="schedule_id" class="form-label">Select Schedule</label>
                            <select name="schedule_id" id="schedule_id" class="form-select" required>
                                <option value="" disabled selected>Select Schedule</option>
                                <!-- Options will be loaded dynamically based on selected class -->
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Schedule</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student Schedule Data -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="mb-4">Student Schedules</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="scheduleTable">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Teacher Name</th>
                                <th class="h6 text-gray-300">Subject</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Room No</th>
                                <th class="h6 text-gray-300">Section</th>
                                <th class="h6 text-gray-300">Timings</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($schedulesData as $schedule)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->id }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->schedule->teacher->staff->name ?? 'N/A' }}</span>
                                    </td>
                                    <!-- Display teacher's name -->
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->schedule->subject->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->manageClass->name }}</span>
                                    </td>

                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->manageClass->numeric_name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->manageSection->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->schedule->timings }}</span>
                                    </td>
                                    <td>
                                        <!-- Edit Button -->
                                        <button type="button"
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editScheduleModal{{ $schedule->id }}">
                                            Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteScheduleModal{{ $schedule->id }}">
                                            Delete
                                        </button>

                                        <!-- View Button - Opens View Modal -->
                                        <button type="button"
                                            class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewScheduleModal"
                                            onclick="fetchStudentScheduleDetails({{ $schedule->student_id }})">
                                            View
                                        </button>


                                    </td>
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editScheduleModal{{ $schedule->id }}" tabindex="-1"
                                        aria-labelledby="editScheduleModalLabel{{ $schedule->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('student_schedule.update', $schedule->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-white"
                                                            id="editScheduleModalLabel{{ $schedule->id }}">
                                                            Edit Schedule
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- Class -->
                                                        <!-- Class (Disabled) -->
                                                        <div class="form-group">
                                                            <label>Class</label>
                                                            <select class="form-control" disabled>
                                                                <option>{{ $schedule->manageClass->name }}</option>
                                                            </select>
                                                            <input type="hidden" name="class_id"
                                                                value="{{ $schedule->class_id }}">
                                                        </div>

                                                        <!-- Student (Disabled) -->
                                                        <div class="form-group">
                                                            <label>Student</label>
                                                            <select class="form-control" disabled>
                                                                <option>{{ $schedule->student->name }}</option>
                                                            </select>
                                                            <input type="hidden" name="student_id"
                                                                value="{{ $schedule->student_id }}">
                                                        </div>


                                                        <!-- Section -->
                                                        <div class="form-group">
                                                            <label>Section</label>
                                                            <select name="section_id" class="form-control" required>
                                                                @foreach ($sections->where('class_id', $schedule->class_id) as $section)
                                                                    <option value="{{ $section->id }}"
                                                                        {{ $schedule->section_id == $section->id ? 'selected' : '' }}>
                                                                        {{ $section->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <!-- Schedule -->
                                                        <div class="form-group">
                                                            <label>Schedule</label>
                                                            <select name="schedule_id" class="form-control" required>
                                                                @foreach ($schedules->where('class_id', $schedule->class_id) as $sch)
                                                                    <option value="{{ $sch->id }}"
                                                                        {{ $schedule->schedule_id == $sch->id ? 'selected' : '' }}>
                                                                        {{ $sch->subject->name }} -
                                                                        {{ $sch->teacher->staff->name ?? 'N/A' }}
                                                                        ({{ $sch->timings }})
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save
                                                            Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Modal (Unique for each schedule) -->
                                    <div class="modal fade" id="deleteScheduleModal{{ $schedule->id }}" tabindex="-1"
                                        aria-labelledby="deleteScheduleModalLabel{{ $schedule->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title text-white"
                                                        id="deleteScheduleModalLabel{{ $schedule->id }}">
                                                        Delete Schedule
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete this schedule?
                                                </div>
                                                <div class="modal-footer">
                                                    <form action="{{ route('student_schedule.destroy', $schedule->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- View Schedule Modal Student -->
    <div class="modal fade" id="viewScheduleModal" tabindex="-1" aria-labelledby="viewScheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text-white" id="viewScheduleModalLabel">View Student Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <table class="table mb-4">
                        <tr>
                            <th>Student Name</th>
                            <td colspan="3" id="viewStudentName">Loading...</td>
                        </tr>
                        <tr>
                            <th>Class</th>
                            <td colspan="3" id="viewStudentClass">Loading...</td>
                        </tr>
                    </table>

                    <div class="table-responsive">
                        <table class="table table-bordered" id="scheduleTable">
                            <thead>
                                <tr>
                                    <th>Teacher</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Room No</th>
                                    <th>Timings</th>
                                    <th>Day</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleTableBody">
                                <tr>
                                    <td colspan="5" class="text-center">Loading schedule...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-success" onclick="printSchedule()">Print</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <script>
        function fetchStudentScheduleDetails(studentId) {
            if (!studentId) return;

            const tbody = document.getElementById('scheduleTableBody');
            const studentNameEl = document.getElementById('viewStudentName');
            const studentClassEl = document.getElementById('viewStudentClass');

            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Loading...</td></tr>';
            studentNameEl.textContent = 'Loading...';
            studentClassEl.textContent = 'Loading...';

            fetch(`/student-schedules/${studentId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status} - ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.length === 0) {
                        tbody.innerHTML =
                            `<tr><td colspan="5" class="text-center">No schedules found for this student.</td></tr>`;
                        studentNameEl.textContent = 'N/A';
                        studentClassEl.textContent = 'N/A';
                        return;
                    }

                    // Set student name and class from the first schedule record
                    studentNameEl.textContent = data[0].student_name || 'N/A';
                    studentClassEl.textContent = data[0].class_name || 'N/A';

                    let rows = '';
                    data.forEach(schedule => {
                        rows += `
                    <tr>
                        <td>${schedule.teacher_name}</td>
                        <td>${schedule.class_name}</td>
                        <td>${schedule.subject_name}</td>
                        <td>${schedule.room_no}</td>
                        <td>${schedule.timings}</td>
                        <td>${schedule.day}</td>
                    </tr>`;
                    });
                    tbody.innerHTML = rows;
                })
                .catch(error => {
                    tbody.innerHTML =
                        `<tr><td colspan="5" class="text-center text-danger">Error loading schedules: ${error.message}</td></tr>`;
                    studentNameEl.textContent = 'Error';
                    studentClassEl.textContent = 'Error';
                    console.error('Error fetching student schedules:', error);
                });
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#class_id').on('change', function() {
                let classId = $(this).val();

                if (classId) {
                    $.ajax({
                        url: '/get-sections-by-class/' + classId,
                        type: 'GET',
                        success: function(data) {
                            $('#section_id').empty().append(
                                '<option value="">Select Section</option>');
                            data.forEach(function(section) {
                                $('#section_id').append(
                                    `<option value="${section.id}">${section.name}</option>`
                                );
                            });
                            // Also clear/reset students dropdown when class changes
                            $('#student_id').empty().append(
                                '<option value="">Select Student</option>');
                        },
                        error: function() {
                            alert('Error fetching sections');
                        }
                    });

                    // Also fetch subjects for the selected class and update schedule dropdown
                    $.ajax({
                        url: '/get-subjects-by-class/' + classId,
                        type: 'GET',
                        success: function(subjects) {
                            $('#schedule_id').empty().append(
                                '<option value="">Select Schedule</option>');
                            subjects.forEach(function(subject) {
                                $('#schedule_id').append(
                                    `<option value="${subject.id}">${subject.name}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Error fetching subjects');
                        }
                    });

                } else {
                    $('#section_id').empty().append('<option value="">Select Section</option>');
                    $('#student_id').empty().append('<option value="">Select Student</option>');
                    $('#schedule_id').empty().append('<option value="">Select Schedule</option>');
                }
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            $('#section_id').on('change', function() {
                let classId = $('#class_id').val();
                let sectionId = $(this).val();

                if (classId && sectionId) {
                    $.ajax({
                        url: `/get-students-by-class-section/${classId}/${sectionId}`,
                        type: 'GET',
                        success: function(students) {
                            $('#student_id').empty().append(
                                '<option value="">Select Student</option>');
                            students.forEach(function(student) {
                                $('#student_id').append(
                                    `<option value="${student.id}">${student.name}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Error fetching students');
                        }
                    });
                } else {
                    $('#student_id').empty().append('<option value="">Select Student</option>');
                }
            });

        });
    </script>

    <script>
        success: function(schedules) {
            $('#schedule_id').empty().append('<option value="">Select Schedule</option>');
            schedules.forEach(function(schedule) {
                $('#schedule_id').append(`<option value="${schedule.id}">${schedule.display}</option>`);
            });
        },
    </script>

    <script>
        $(document).ready(function() {
            $('#class_id').on('change', function() {
                let classId = $(this).val();

                if (classId) {
                    // Fetch schedules for selected class via AJAX
                    $.ajax({
                        url: '/get-schedules-by-class/' + classId,
                        type: 'GET',
                        success: function(response) {
                            $('#schedule_id').empty().append(
                                '<option value="" disabled selected>Select Schedule</option>'
                            );

                            response.forEach(function(schedule) {
                                $('#schedule_id').append(
                                    `<option value="${schedule.id}">${schedule.display}</option>`
                                );
                            });
                        },
                        error: function() {
                            alert('Failed to load schedules.');
                        }
                    });
                } else {
                    $('#schedule_id').empty().append(
                        '<option value="" disabled selected>Select Schedule</option>');
                }
            });
        });
    </script>

    {{-- View Modal CSS --}}
    <style>
        .modal-header {
            background-color: #5f4b8b;
            color: white;
        }

        .table th {
            background-color: #f4f4f9;
            font-weight: bold;
        }

        .table td {
            font-size: 14px;
        }
    </style>
@endsection
