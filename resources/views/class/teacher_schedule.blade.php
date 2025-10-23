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
                    <li><span class="text-main-600 fw-normal text-15">Teacher Schedule</span></li>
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

                                    <!-- View Button - Opens Teacher View Modal -->
                                    <button type="button"
                                        class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-success-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewTeacherScheduleModal"
                                        onclick="fetchTeacherScheduleDetails({{ $schedule->teacher_id }})">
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
                        <h5 class="modal-title text-white">Add New Schedule</h5>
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

        <!-- Teacher Schedule Modal -->
        <div class="modal fade" id="viewTeacherScheduleModal" tabindex="-1" aria-labelledby="viewTeacherScheduleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title text-white" id="viewTeacherScheduleModalLabel">
                            View Teacher Schedule</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <table class="table mb-4">
                            <tr>
                                <th>Teacher Name</th>
                                <td colspan="3" id="viewTeacherName">Loading...</td>
                            </tr>
                        </table>

                        <div class="table-responsive">
                            <table class="table table-bordered" id="teacherScheduleTable">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Timings</th>
                                        <th>Day</th>
                                    </tr>
                                </thead>
                                <tbody id="teacherScheduleTableBody">
                                    <tr>
                                        <td colspan="4" class="text-center">Loading
                                            schedule...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" onclick="printTeacherSchedule()">Print</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>

        <script>
            function fetchScheduleDirect(teacherId) {
                const classSelect = document.getElementById('viewClassSelect');
                const tableBody = document.getElementById('scheduleTableBody');
                if (classSelect) classSelect.value = '';

                fetch(`/get-schedule-teacher/${teacherId}`)
                    .then(r => r.json())
                    .then(data => {
                        tableBody.innerHTML = '';
                        if (!data.length) {
                            tableBody.innerHTML =
                                `<tr><td colspan="5" class="text-center">No schedule found for this teacher.</td></tr>`;
                            return;
                        }
                        data.forEach(s => {
                            tableBody.insertAdjacentHTML('beforeend', `
                    <tr>
                        <td>${s.teacher_name}</td>
                        <td>${s.class_name}</td>
                        <td>${s.subject_name}</td>
                        <td>${s.timings}</td>
                        <td>${s.day}</td>
                    </tr>
                `);
                        });
                    });
            }
        </script>

        <script>
            // ===== View Modal: fetch by teacher, optional client-side class filter =====
            function fetchScheduleDirect(teacherId) {
                const teacherSelect = document.getElementById('viewTeacherSelect');
                const classSelect = document.getElementById('viewClassSelect');
                const tableBody = document.getElementById('scheduleTableBody');

                if (teacherSelect) teacherSelect.value = teacherId || '';
                if (classSelect) classSelect.value = '';

                return fetch(`/get-schedule-teacher/${teacherId}`)
                    .then(r => r.json())
                    .then(data => {
                        tableBody.innerHTML = '';
                        if (!data.length) {
                            tableBody.innerHTML =
                                `<tr><td colspan="5" class="text-center">No schedule found for this teacher.</td></tr>`;
                            return;
                        }
                        data.forEach(s => {
                            tableBody.insertAdjacentHTML('beforeend', `
                    <tr>
                        <td>${s.teacher_name}</td>
                        <td>${s.class_name}</td>
                        <td>${s.subject_name}</td>
                        <td>${s.timings}</td>
                        <td>${s.day}</td>
                    </tr>
                `);
                        });
                    });
            }

            function fetchSchedule() {
                const teacherId = document.getElementById('viewTeacherSelect')?.value || '';
                const classId = document.getElementById('viewClassSelect')?.value || '';
                const body = document.getElementById('scheduleTableBody');

                if (!teacherId) {
                    body.innerHTML =
                        `<tr><td colspan="5" class="text-center">Please select a teacher to view the schedule.</td></tr>`;
                    return;
                }

                fetchScheduleDirect(teacherId).then(() => {
                    if (!classId) return;

                    const classText = document.querySelector(`#viewClassSelect option[value="${classId}"]`)?.textContent
                        ?.trim() || '';
                    const rows = Array.from(document.querySelectorAll('#scheduleTableBody tr'));
                    let visible = 0;
                    rows.forEach(r => {
                        const cls = r.children[1]?.textContent?.trim();
                        const show = (cls === classText);
                        r.style.display = show ? '' : 'none';
                        if (show) visible++;
                    });
                    if (!visible) {
                        body.innerHTML =
                            `<tr><td colspan="5" class="text-center">No schedule found for this teacher in the selected class.</td></tr>`;
                    }
                });
            }

            // ===== Print (safe): opens a new window and prints =====
            function printSchedule() {
                const table = document.getElementById('scheduleTable');
                if (!table) return;

                const w = window.open('', '_blank');
                w.document.write(`
        <html>
        <head>
            <title>Teacher Schedule</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 24px; }
                h2 { margin: 0 0 16px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #333; padding: 8px; font-size: 12px; text-align: left; }
                th { background: #f4f4f9; }
                @media print { @page { size: A4; margin: 16mm; } }
            </style>
        </head>
        <body>
            <h2>Teacher Schedule</h2>
            ${table.outerHTML}
        </body>
        </html>
            `);
                w.document.close();
                w.focus();
                w.print();
                w.close();
            }

            // ===== Add Schedule Modal: dynamic rows + clash check (single binding) =====
            document.addEventListener('DOMContentLoaded', () => {
                const classSelect = document.getElementById('class_id');
                const tbody = document.getElementById('scheduleBody');

                if (classSelect && tbody) {
                    classSelect.addEventListener('change', function() {
                        const classId = this.value;
                        tbody.innerHTML = '';
                        if (!classId) return;

                        fetch('/get-subjects-teachers/' + classId)
                            .then(res => res.json())
                            .then(data => {
                                data.subjects.forEach(subject => {
                                    const row = document.createElement('tr');

                                    const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                                    const dayHTML = days.map(day => `
                            <div class="form-check me-2 mb-2">
                                <input class="form-check-input" type="checkbox" name="days[${subject.id}][]" value="${day}">
                                <label class="form-check-label">${day}</label>
                            </div>
                        `).join('');

                                    row.innerHTML = `
                            <td>
                                <input type="text" class="form-control" value="${subject.name}" readonly>
                                <input type="hidden" name="subjects[]" value="${subject.id}">
                            </td>
                            <td>
                                <select class="form-select teacher-select" name="teachers[]" required>
                                    <option value="" disabled selected>Select Teacher</option>
                                    ${data.teachers.map(t => `<option value="${t.id}">${t.staff_name}</option>`).join('')}
                                </select>
                            </td>
                            <td>
                                <select class="form-select time-slot" name="start_time[]" required>
                                    <option value="" disabled selected>Select Time</option>
                                    @php
                                        $start = strtotime('08:00');
                                        $end = strtotime('13:00'); // 1PM last start (till 2PM)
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

                                    // compute end time when start time changes
                                    const timeSelect = row.querySelector('.time-slot');
                                    timeSelect.addEventListener('change', () => {
                                        const selected = timeSelect.value; // HH:mm
                                        const endInput = row.querySelector('.end-time');
                                        if (selected) {
                                            const [h, m] = selected.split(':').map(Number);
                                            const d = new Date();
                                            d.setHours(h + 1, m, 0, 0);
                                            endInput.value = d.toTimeString().slice(0,
                                                5); // HH:mm
                                        }
                                    });

                                    // unified clash check binder
                                    const teacherSelect = row.querySelector('.teacher-select');
                                    const checkboxes = row.querySelectorAll(
                                        'input[type="checkbox"]');

                                    const bindClash = () => {
                                        const teacherId = teacherSelect.value;
                                        const startTime = timeSelect.value;
                                        const endTime = row.querySelector('.end-time').value;
                                        const checkedDays = Array.from(checkboxes).filter(cb =>
                                            cb.checked).map(cb => cb.value);

                                        if (teacherId && startTime && endTime && checkedDays
                                            .length) {
                                            fetch('/check-schedule-clash', {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'X-CSRF-TOKEN': document
                                                            .querySelector(
                                                                'meta[name="csrf-token"]')
                                                            .getAttribute('content'),
                                                    },
                                                    body: JSON.stringify({
                                                        teacher_id: teacherId,
                                                        start_time: startTime,
                                                        end_time: endTime,
                                                        days: checkedDays
                                                    })
                                                })
                                                .then(r => r.json())
                                                .then(resp => {
                                                    if (resp.clash) {
                                                        toastr.warning(
                                                            '⚠️ This teacher already has a class during this time on selected days!'
                                                        );
                                                    }
                                                });
                                        }
                                    };

                                    teacherSelect.addEventListener('change', bindClash);
                                    timeSelect.addEventListener('change', bindClash);
                                    checkboxes.forEach(cb => cb.addEventListener('change',
                                        bindClash));
                                });
                            });
                    });
                }

                // Defensive: compute end-time for any row created elsewhere
                document.addEventListener('change', function(e) {
                    if (e.target.classList.contains('time-slot')) {
                        const selected = e.target.value;
                        const endInput = e.target.closest('tr')?.querySelector('.end-time');
                        if (selected && endInput) {
                            const [h, m] = selected.split(':').map(Number);
                            const d = new Date();
                            d.setHours(h + 1, m, 0, 0);
                            endInput.value = d.toTimeString().slice(0, 5);
                        }
                    }
                });
            });
        </script>

        <script>
            function fetchTeacherScheduleDetails(teacherId) {
                if (!teacherId) {
                    console.warn("⚠️ No teacherId provided!");
                    return;
                }

                console.log("📌 Fetching schedule for teacherId:", teacherId);

                const tbody = document.getElementById('teacherScheduleTableBody');
                const teacherNameEl = document.getElementById('viewTeacherName');

                tbody.innerHTML = '<tr><td colspan="4" class="text-center">Loading...</td></tr>';
                teacherNameEl.textContent = 'Loading...';

                fetch(`/get-schedule-teacher/${teacherId}`)
                    .then(response => {
                        console.log("✅ Fetch response received:", response);

                        if (!response.ok) {
                            throw new Error(`HTTP error! Status: ${response.status} - ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log("📊 Parsed JSON data:", data);

                        if (!data || data.length === 0) {
                            console.warn("⚠️ No schedules found for this teacher.");
                            tbody.innerHTML =
                                `<tr><td colspan="4" class="text-center">No schedules found for this teacher.</td></tr>`;
                            teacherNameEl.textContent = 'N/A';
                            return;
                        }

                        // Set teacher name from first record
                        teacherNameEl.textContent = data[0].teacher_name || 'N/A';
                        console.log("👨‍🏫 Teacher Name set:", teacherNameEl.textContent);

                        let rows = '';
                        data.forEach((schedule, index) => {
                            console.log(`📌 Processing schedule #${index + 1}:`, schedule);
                            rows += `
                        <tr>
                            <td>${schedule.class_name}</td>
                            <td>${schedule.subject_name}</td>
                            <td>${schedule.timings}</td>
                            <td>${schedule.day}</td>
                        </tr>`;
                        });
                        tbody.innerHTML = rows;
                        console.log("✅ Table updated with schedules.");
                    })
                    .catch(error => {
                        console.error("❌ Error fetching teacher schedules:", error);
                        tbody.innerHTML =
                            `<tr><td colspan="4" class="text-center text-danger">Error loading schedules: ${error.message}</td></tr>`;
                        teacherNameEl.textContent = 'Error';
                    });
            }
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

    </div>
@endsection
