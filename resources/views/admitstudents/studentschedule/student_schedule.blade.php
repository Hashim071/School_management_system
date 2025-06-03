@extends('layouts.student_layout')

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
                <li><a href="{{ route('admitstudents.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Student Schedule</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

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


                                        <!-- View Button - Opens View Modal -->
                                        <button type="button"
                                            class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewScheduleModal"
                                            onclick="fetchStudentScheduleDetails({{ $schedule->student_id }})">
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


    <!-- View Schedule Modal for Student Schedule -->
    <div class="modal fade" id="viewScheduleModal" tabindex="-1" aria-labelledby="viewScheduleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 rounded-4 shadow"
                style="backdrop-filter: blur(12px); background: rgba(255, 255, 255, 0.85);">

                <!-- Header -->
                <div class="modal-header border-bottom-0"
                    style="border-radius: 1rem 1rem 0 0; background: rgba(240, 244, 250, 0.8);">
                    <h5 class="modal-title fw-bold text-dark" id="viewScheduleModalLabel">
                        🎓 Student Schedule Overview
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 pb-4">

                    <!-- Student Info -->
                    <div class="row g-2 mb-4 p-3 shadow-sm rounded-4" style="background: #f1f5f9;">
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-1">👤 Student Name</label>
                            <div class="form-control border-0 bg-white shadow-sm">{{ auth()->user()->name ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-1">🆔 Roll No</label>
                            <div class="form-control border-0 bg-white shadow-sm">{{ $student->roll_no ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted mb-1">🏷️ Section</label>
                            <div class="form-control border-0 bg-white shadow-sm">
                                {{ $student->manageSection->name ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- Schedule Table -->
                    <div class="table-responsive rounded-4 shadow-sm overflow-hidden">
                        <table class="table table-hover align-middle mb-0" style="background: white;">
                            <thead style="background-color: #f0f4f8;">
                                <tr class="text-muted small">
                                    <th>👨‍🏫 Teacher</th>
                                    <th>🏫 Class</th>
                                    <th>📘 Subject</th>
                                    <th>🚪 Room No</th>
                                    <th>🕒 Timings</th>
                                    <th>📅 Day</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleTableBody" class="table-light">
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Click the View button to load your schedule.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer border-top-0"
                    style="background: rgba(240, 244, 250, 0.8); border-radius: 0 0 1rem 1rem;">
                    <button type="button" class="btn btn-dark rounded-pill px-4" onclick="printSchedule()">🖨️
                        Print</button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>


    <script>
        function printSchedule() {
            const printContent = document.querySelector('#viewScheduleModal .modal-body').innerHTML;

            const printWindow = window.open('', '', 'width=1000,height=800');
            printWindow.document.write(`
            <html>
                <head>
                    <title>Print Schedule</title>
                    <style>
                        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background: #fff; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        table, th, td { border: 1px solid #ccc; }
                        th, td { padding: 10px; text-align: left; }
                        th { background: #f0f0f0; }
                        .info-box { margin-bottom: 20px; padding: 10px; border: 1px solid #ddd; }
                        .info-box label { font-weight: bold; display: block; margin-bottom: 5px; }
                    </style>
                </head>
                <body>
                    <h2>Student Schedule</h2>
                    ${printContent}
                </body>
            </html>
        `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        }
    </script>

    {{-- View Schedule Modal Script --}}
    <script>
        function fetchStudentScheduleDetails(studentId) {
            const tbody = document.getElementById('scheduleTableBody');
            tbody.innerHTML = `<tr><td colspan="5" class="text-center">Loading...</td></tr>`;

            fetch(`/admitstudent/student-schedule/${studentId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="5" class="text-center">No schedule found.</td></tr>`;
                        return;
                    }

                    let rows = '';
                    data.forEach(schedule => {
                        rows += `
                        <tr>
                            <td>${schedule.teacher_name}</td>
                            <td>${schedule.class_name}</td>
                            <td>${schedule.subject_name}</td>
                            <td>${schedule.room_no}</td>  <!-- yahan manageClass.numeric_name show hoga -->
                            <td>${schedule.timings}</td>
                            <td>${schedule.day}</td>
                        </tr>
                        `;
                    });

                    tbody.innerHTML = rows;
                })
                .catch(err => {
                    console.error(err);
                    tbody.innerHTML =
                        `<tr><td colspan="5" class="text-center text-danger">Error loading schedule.</td></tr>`;
                });
        }
    </script>
@endsection
