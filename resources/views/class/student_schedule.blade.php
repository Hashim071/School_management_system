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

        <!-- Student Schedule Form -->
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
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->schedule->teacher->name ?? 'N/A' }}</span>
                                    </td>
                                    <!-- Display teacher's name -->
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->schedule->subject->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->manageClass->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->manageSection->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->schedule->timings }}</span>
                                    </td>
                                    <td>
                                        <!-- Edit Button - Opens Edit Modal -->
                                        <button type="button"
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editScheduleModal">
                                            Edit
                                        </button>

                                        <!-- Delete Button - Opens Delete Modal -->
                                        <button type="button"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#deleteScheduleModal">
                                            Delete
                                        </button>

                                        <!-- View Button - Opens View Modal -->
                                        <button type="button"
                                            class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewScheduleModal"
                                            onclick="fetchScheduleDetails">
                                            View
                                        </button>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editScheduleModal" tabindex="-1" aria-labelledby="editScheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editScheduleForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="editScheduleModalLabel">Edit Schedule</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Form fields for editing -->
                        <div class="form-group">
                            <label for="editClass">Class</label>
                            <select id="editClass" class="form-control">
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editSection">Section</label>
                            <select id="editSection" class="form-control">
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editTimings">Timings</label>
                            <input type="text" class="form-control" id="editTimings">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteScheduleModal" tabindex="-1" aria-labelledby="deleteScheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteScheduleModalLabel">Delete Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this schedule?
                </div>
                <div class="modal-footer">
                    <form action="" method="POST" id="deleteScheduleForm">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- View Schedule Modal for Student Schedule -->
    <div class="modal fade" id="viewScheduleModal" tabindex="-1" aria-labelledby="viewScheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewScheduleModalLabel">View Student Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Filter Options: Class and Teacher -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="viewClassSelect" class="form-label">Select Class (Optional)</label>
                            <select class="form-select" id="viewClassSelect" onchange="fetchStudentSchedule()">
                                <option value="">All Classes</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="viewTeacherSelect" class="form-label">Select Teacher</label>
                            <select class="form-select" id="viewTeacherSelect" onchange="fetchStudentSchedule()">
                                <option value="" selected disabled>Select Teacher</option>
                                @foreach ($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->staff->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Schedule Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered" id="scheduleTable">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Timings</th>
                                    <th>Day</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleTableBody">
                                <tr>
                                    <td colspan="5" class="text-center">Please select a teacher to view the schedule.
                                    </td>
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
        $(document).ready(function() {
            // Trigger the AJAX request when the class or section changes
            $('#class_id, #section_id').change(function() {
                var classId = $('#class_id').val();
                var sectionId = $('#section_id').val();

                // Only make the AJAX request if both class and section are selected
                if (classId && sectionId) {
                    $.ajax({
                        url: '/fetch-schedules/' + classId + '/' +
                            sectionId, // Correct the URL here
                        method: 'GET',
                        success: function(response) {
                            // Update the table with the filtered schedules
                            $('#scheduleTable tbody').html(response.html);
                        }
                    });
                }
            });
        });
    </script>

    <script>
        function fetchStudentSchedule() {
            // Get selected values
            var classId = document.getElementById('viewClassSelect').value;
            var teacherId = document.getElementById('viewTeacherSelect').value;

            // Check if class and teacher are selected
            if (classId && teacherId) {
                $.ajax({
                    url: '/fetch-student-schedule', // Your route to get student schedules
                    method: 'GET',
                    data: {
                        class_id: classId,
                        teacher_id: teacherId,
                    },
                    success: function(response) {
                        // If schedules are found, populate the table
                        if (response.schedules.length > 0) {
                            var html = '';
                            response.schedules.forEach(function(schedule) {
                                html += '<tr>';
                                html += '<td>' + schedule.student.name + '</td>';
                                html += '<td>' + schedule.manageClass.name + '</td>';
                                html += '<td>' + schedule.schedule.subject.name + '</td>';
                                html += '<td>' + schedule.schedule.timings + '</td>';
                                html += '<td>' + schedule.schedule.day + '</td>';
                                html += '</tr>';
                            });
                            $('#scheduleTableBody').html(html);
                        } else {
                            $('#scheduleTableBody').html(
                                '<tr><td colspan="5" class="text-center">No schedules found.</td></tr>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching data: ', error);
                        $('#scheduleTableBody').html(
                            '<tr><td colspan="5" class="text-center">Error fetching schedules.</td></tr>');
                    }
                });
            }
        }
    </script>

    <script>
        function printSchedule() {
            var content = document.getElementById('scheduleTable').outerHTML;
            var printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Student Schedule</title></head><body>');
            printWindow.document.write(content);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
    </script>
@endsection

@section('scripts')
    <script>
        function editSchedule(id) {
            // Ajax call to fetch schedule details and populate modal fields
            $.ajax({
                url: '/class/student-schedules/' + id + '/edit',
                method: 'GET',
                success: function(response) {
                    $('#editClass').val(response.schedule.class_id);
                    $('#editSection').val(response.schedule.section_id);
                    $('#editTimings').val(response.schedule.schedule.timings);
                }
            });
        }

        function deleteSchedule(id) {
            $('#deleteScheduleForm').attr('action', '/class/student-schedules/' + id);
        }

        function viewSchedule(id) {
            $.ajax({
                url: '/class/student-schedules/' + id + '/view',
                method: 'GET',
                success: function(response) {
                    $('#viewScheduleDetails').html(response.schedule.details);
                }
            });
        }
    </script>
@endsection
