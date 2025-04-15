@extends('layouts.admin_layout')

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
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Schedule</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                    Add New Schedule
                </button>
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
                                    <!-- Edit Button - Opens Edit Modal -->
                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editScheduleModal{{ $schedule->id }}">
                                        Edit
                                    </button>

                                    <!-- Delete Button - Opens Delete Modal -->
                                    <button type="button"
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteScheduleModal{{ $schedule->id }}">
                                        Delete
                                    </button>
                                    <!-- View Button - Opens View Modal -->
                                    <button type="button"
                                        class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewScheduleModal"
                                        onclick="fetchScheduleDirect({{ $schedule->teacher->id }})", '{{ $schedule->teacher->staff->name }}'
                                        , '{{ $schedule->manageClass->name }}' , '{{ $schedule->subject->name }}'
                                        , '{{ $schedule->timings }}' , '{{ $schedule->day }}' )">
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

        <!-- Add Schedule Modal -->
        <div class="modal fade" id="addScheduleModal" tabindex="-1" aria-labelledby="addScheduleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Schedule</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('schedules.store') }}" method="POST" id="scheduleForm">
                        @csrf
                        <div class="modal-body">
                            <!-- Class Selection -->
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="class_id" class="form-label">Class</label>
                                    <select class="form-select" id="class_id" name="class_id" required>
                                        <option value="" selected disabled>Select Class</option>
                                        @foreach ($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Subject and Teacher Details -->
                            <div class="row">
                                <div class="col-md-12">
                                    <h6>Subjects & Schedule</h6>
                                    <div id="subjectsContainer" class="table-responsive">
                                        <table class="table table-bordered mt-3">
                                            <thead>
                                                <tr>
                                                    <th>Subject</th>
                                                    <th>Teacher</th>
                                                    <th>Time</th>
                                                    {{-- <th>End Time</th> --}}
                                                    <th>Days</th>
                                                </tr>
                                            </thead>
                                            <tbody id="scheduleBody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Schedule</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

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
            data.subjects.forEach(subject => {
                let row = document.createElement('tr');
                // ... generate row HTML ...
                tbody.appendChild(row);

                // BIND clash check
                const teacherSelect = row.querySelector('select[name="teachers[]"]');
                const startTimeSelect = row.querySelector('select[name="start_time[]"]');

                [teacherSelect, startTimeSelect].forEach(input => {
                    input.addEventListener('change', () => {
                        const teacherId = teacherSelect.value;
                        const startTime = startTimeSelect.value;
                        const endTime = row.querySelector('input[name="end_time[]"]').value;
                        const checkedDays = Array.from(row.querySelectorAll(
                                'input[type="checkbox"]:checked'))
                            .map(dayCheckbox => dayCheckbox.value);

                        if (teacherId && startTime && endTime && checkedDays.length > 0) {
                            fetch('/check-schedule-clash', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector(
                                            'meta[name="csrf-token"]').getAttribute('content'),
                                    },
                                    body: JSON.stringify({
                                        teacher_id: teacherId,
                                        start_time: startTime,
                                        end_time: endTime,
                                        days: checkedDays
                                    })
                                })
                                .then(res => res.json())
                                .then(data => {
                                    if (data.clash) {
                                        toastr.warning(
                                            '⚠️ This teacher already has a class during this time on selected days!'
                                        );
                                    }
                                });
                        }
                    });
                });
            });
        </script>

        <script>
            function fetchScheduleDirect(teacherId) {
                document.getElementById('viewTeacherSelect').value = teacherId;
                document.getElementById('viewClassSelect').value = '';
                fetch(`/get-schedule-teacher/${teacherId}`)
                    .then(response => response.json())
                    .then(data => {
                        let tableBody = document.getElementById('scheduleTableBody');
                        tableBody.innerHTML = '';

                        if (data.length === 0) {
                            tableBody.innerHTML =
                                `<tr><td colspan="5" class="text-center">No schedule found for this teacher.</td></tr>`;
                        } else {
                            data.forEach(schedule => {
                                tableBody.innerHTML += `
                        <tr>
                            <td>${schedule.teacher_name}</td>
                            <td>${schedule.class_name}</td>
                            <td>${schedule.subject_name}</td>
                            <td>${schedule.timings}</td>
                            <td>${schedule.day}</td>
                        </tr>`;
                            });
                        }
                    });
            }
        </script>

        <script>
            function printSchedule() {
                let content = document.getElementById('scheduleTable').outerHTML;
                let original = document.body.innerHTML;
                document.body.innerHTML = `
            <html><head><title>Schedule</title>
            <style>table { width: 100%; border-collapse: collapse; } th, td { border: 1px solid #333; padding: 10px; }</style>
            </head><body>${content}</body></html>`;
                window.print();
                document.body.innerHTML = original;
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('class_id').addEventListener('change', function() {
                    let classId = this.value;
                    let tbody = document.getElementById('scheduleBody');
                    tbody.innerHTML = '';

                    if (classId) {
                        fetch('/get-subjects-teachers/' + classId)
                            .then(res => res.json())
                            .then(data => {
                                data.subjects.forEach(subject => {
                                    let row = document.createElement('tr');
                                    let days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                                    let dayHTML = days.map(day => `
                                <div class="form-check me-2">
                                    <input class="form-check-input" type="checkbox" name="days[${subject.id}][]" value="${day}">
                                    <label class="form-check-label">${day}</label>
                                </div>`).join('');

                                    row.innerHTML = `
                                <td>
                                    <input type="text" class="form-control" value="${subject.name}" readonly>
                                    <input type="hidden" name="subjects[]" value="${subject.id}">
                                </td>
                                <td>
                                    <select class="form-select" name="teachers[]" required>
                                        <option value="" disabled selected>Select Teacher</option>
                                        ${data.teachers.map(teacher => `<option value="${teacher.id}">${teacher.staff_name}</option>`).join('')}
                                    </select>
                                </td>
                                <td><select class="form-select time-slot" name="start_time[]" required>
                                    <option value="" disabled selected>Select Time</option>
                                    @php
                                        $start = strtotime('08:00');
                                        $end = strtotime('13:00'); // last slot is 1pm to 2pm
                                    @endphp
                                    @for ($time = $start; $time <= $end; $time += 3600)
                                        <option value="{{ date('H:i', $time) }}">{{ date('g:i A', $time) }} - {{ date('g:i A', $time + 3600) }}</option>
                                    @endfor
                                </select>
                                <input type="hidden" class="end-time" name="end_time[]" />
                                </td>
                                <td><div class="d-flex flex-wrap">${dayHTML}</div></td>
                            `;
                                    tbody.appendChild(row);
                                });
                            });
                    }
                });

            });
        </script>

        <script>
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('time-slot')) {
                    const selected = e.target.value;
                    const endInput = e.target.closest('tr').querySelector('.end-time');
                    if (selected) {
                        const [hour, minute] = selected.split(':');
                        const date = new Date();
                        date.setHours(+hour + 1, +minute);
                        const endFormatted = date.toTimeString().substring(0, 5);
                        endInput.value = endFormatted;
                    }
                }
            });
        </script>

        <script>
            row.querySelectorAll('select[name="teachers[]"], select[name="start_time[]"]').forEach(input => {
                input.addEventListener('change', () => {
                    const teacherId = row.querySelector('select[name="teachers[]"]').value;
                    const startTime = row.querySelector('select[name="start_time[]"]').value;
                    const endTime = row.querySelector('input[name="end_time[]"]').value;
                    const checkedDays = Array.from(row.querySelectorAll('input[type="checkbox"]:checked'))
                        .map(dayCheckbox => dayCheckbox.value);

                    if (teacherId && startTime && endTime && checkedDays.length > 0) {
                        fetch('/check-schedule-clash', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                        .getAttribute('content'),
                                },
                                body: JSON.stringify({
                                    teacher_id: teacherId,
                                    start_time: startTime,
                                    end_time: endTime,
                                    days: checkedDays
                                })
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.clash) {
                                    toastr.warning(
                                        '⚠️ This teacher already has a class during this time on selected days!'
                                    );
                                }
                            });
                    }
                });
            });
        </script>


    </div>
@endsection

{{-- <script>
    // Add after row.innerHTML
    row.querySelectorAll('select[name="teachers[]"], input[name="start_time[]"], input[name="end_time[]"]').forEach(
        input => {
            input.addEventListener('change', () => {
                const teacherId = row.querySelector('select[name="teachers[]"]').value;
                const startTime = row.querySelector('input[name="start_time[]"]').value;
                const endTime = row.querySelector('input[name="end_time[]"]').value;
                const checkedDays = Array.from(row.querySelectorAll('input[type="checkbox"]:checked'))
                    .map(dayCheckbox => dayCheckbox.value);

                if (teacherId && startTime && endTime && checkedDays.length > 0) {
                    fetch('/check-schedule-clash', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .getAttribute('content'),
                            },
                            body: JSON.stringify({
                                teacher_id: teacherId,
                                start_time: startTime,
                                end_time: endTime,
                                days: checkedDays
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            let warningEl = row.querySelector('.clash-warning');
                            if (!warningEl) {
                                warningEl = document.createElement('div');
                                warningEl.classList.add('text-danger', 'clash-warning', 'mt-1');
                                row.appendChild(warningEl);
                            }

                            warningEl.textContent = data.clash ?
                                '⚠️ This teacher already has a class scheduled at this time on selected day(s).' :
                                '';
                        });
                }
            });
        });
</script> --}}
