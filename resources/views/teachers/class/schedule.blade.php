@extends('layouts.teacher_layout')

@section('content')
    <div class="dashboard-body">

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

        
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('teachers.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Schedule</span></li>
                </ul>
            </div>
        </div>


        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Teacher</th>
                            <th class="h6 text-gray-300">Class</th>
                            <th class="h6 text-gray-300">Subject</th>
                            <th class="h6 text-gray-300">Timings</th>
                            <th class="h6 text-gray-300">Day</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schedules as $schedule)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->id }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->teacher->staff->name }}</span>
                                </td>

                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->manageClass->name }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->subject->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->timings }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->day }}</span></td>
                                <td>

                                    <!-- View Button - Opens View Modal -->
                                    <button type="button"
                                        class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewScheduleModal"
                                        onclick="fetchScheduleDirect({{ $schedule->teacher->id }})">
                                        View
                                    </button>


                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $schedules->links() }}
            </div>
        </div>


        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- View Schedule Modal -->
        <div class="modal fade" id="viewScheduleModal" tabindex="-1" aria-labelledby="viewScheduleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Schedule</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="viewClassSelect" class="form-label">Select Class (Optional)</label>
                                <select class="form-select" id="viewClassSelect" onchange="fetchSchedule()">
                                    <option value="">All Classes</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="viewTeacherSelect" class="form-label">Select Teacher</label>
                                <select class="form-select" id="viewTeacherSelect" onchange="fetchSchedule()">
                                    <option value="" selected disabled>Select Teacher</option>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->staff->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="scheduleTable">
                                <thead>
                                    <tr>
                                        <th>Teacher</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Timings</th>
                                        <th>Day</th>
                                    </tr>
                                </thead>
                                <tbody id="scheduleTableBody">
                                    <tr>
                                        <td colspan="5" class="text-center">Please select a teacher to view the
                                            schedule.</td>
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
            function fetchScheduleDirect(teacherId) {
                // Clear previous data
                const tableBody = document.getElementById('scheduleTableBody');
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Loading...</td></tr>';

                // Fetch schedule data for the selected teacher
                fetch(`/get-schedule-teacher/${teacherId}`)
                    .then(response => response.json())
                    .then(data => {
                        // Empty the table body before adding new rows
                        tableBody.innerHTML = '';

                        // Check if the response has an error
                        if (data.error) {
                            tableBody.innerHTML = `<tr><td colspan="5" class="text-center">${data.error}</td></tr>`;
                        } else {
                            // Loop through the data and create rows for each schedule entry
                            data.forEach(schedule => {
                                tableBody.innerHTML += `
                        <tr>
                            <td>${schedule.teacher_name}</td>
                            <td>${schedule.class_name}</td>
                            <td>${schedule.subject_name}</td>
                            <td>${schedule.timings}</td>
                            <td>${schedule.day}</td>
                        </tr>
                    `;
                            });
                        }
                    })
                    .catch(error => {
                        tableBody.innerHTML =
                            `<tr><td colspan="5" class="text-center">Error loading schedule data.</td></tr>`;
                        console.error('Error fetching schedule:', error);
                    });
            }
        </script>

        <script>
            function printSchedule() {
                // Get the modal content
                const modalContent = document.getElementById('viewScheduleModal').querySelector('.modal-body').innerHTML;
                const printWindow = window.open('', '_blank');
                printWindow.document.open();
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Schedule</title>
                            <style>
                                body {
                                    font-family: Arial, sans-serif;
                                    margin: 0;
                                    padding: 20px;
                                }
                                table {
                                    width: 100%;
                                    border-collapse: collapse;
                                }
                                th, td {
                                    border: 1px solid #ccc;
                                    padding: 8px;
                                    text-align: left;
                                }
                                th {
                                    background-color: #f2f2f2;
                                }
                                .modal-header {
                                    display: none;
                                }
                            </style>
                        </head>
                        <body>
                            <h2>Schedule</h2>
                            ${modalContent} <!-- Insert the modal content here -->
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            }
        </script>

    </div>
@endsection
