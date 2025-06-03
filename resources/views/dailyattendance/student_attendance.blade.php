@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Daily Attendance</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Button for All Attendance -->
        <div class="mb-3">
            <a href="{{ route('student_attendance.all') }}" class="btn btn-secondary rounded-pill py-9 px-24">
                View All Attendance Records
            </a>
        </div>

        <!-- Attendance Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('student_attendance.search') }}" method="GET" class="search-input-form">
                    <div class="search-input">
                        <label for="date" class="text-gray-600 text-13">Select Date:</label>
                        <input type="date" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="date"
                            required>
                    </div>

                    <div class="search-input">
                        <label for="class_id" class="text-gray-600 text-13">Select Class:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="class_id" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @if ($class->id == old('class_id', $classId)) selected @endif>
                                    {{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-input">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Attendance Form End -->

        <!-- Class Filter Form for All Attendance -->
        <form method="GET" action="{{ route('student_attendance.all') }}"
            class="mb-4 mt-12 d-flex gap-3 align-items-center">
            <label for="class_id" class="text-gray-600 text-13 mb-0">Filter by Class:</label>
            <select name="class_id" id="class_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                style="width: 200px;">
                <option value="">All Classes</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" {{ $class->id == $classId ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-main rounded-pill py-9 px-24">Filter</button>
        </form>

        <!-- If students are available for the selected date and class -->
        @if (isset($students))
            <form action="{{ route('student_attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="class_id" value="{{ $classId }}">
                <input type="hidden" name="date" value="{{ $date }}">

                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th class="h6 text-gray-300">#SL</th>
                                    <th class="h6 text-gray-300">Name</th>
                                    <th class="h6 text-gray-300">Email</th>
                                    <th class="h6 text-gray-300">Roll No</th>
                                    <th class="h6 text-gray-300"><input type="checkbox" id="presentAll"> Present All</th>
                                    <th class="h6 text-gray-300"><input type="checkbox" id="lateAll" checked> Late All
                                    </th>
                                    <th class="h6 text-gray-300"><input type="checkbox" id="absentAll"> Absent All</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $index => $student)
                                    <tr>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $index + 1 }}</span></td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->name }}</span></td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->email }}</span></td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->roll_no }}</span>
                                        </td>

                                        <td>
                                            <input type="radio" name="attendance[{{ $student->id }}][status]"
                                                value="present" class="present-radio"
                                                @if (isset($attendanceStatus[$student->id]) && $attendanceStatus[$student->id] == 'present') checked @endif>
                                        </td>
                                        <td>
                                            <input type="radio" name="attendance[{{ $student->id }}][status]"
                                                value="late" class="late-radio"
                                                @if (isset($attendanceStatus[$student->id]) && $attendanceStatus[$student->id] == 'late') checked @endif>
                                        </td>
                                        <td>
                                            <input type="radio" name="attendance[{{ $student->id }}][status]"
                                                value="absent" class="absent-radio"
                                                @if (isset($attendanceStatus[$student->id]) && $attendanceStatus[$student->id] == 'absent') checked @endif>
                                        </td>

                                        <input type="hidden" name="attendance[{{ $student->id }}][student_id]"
                                            value="{{ $student->id }}">
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <button type="submit" class="btn btn-primary rounded-pill py-9 w-100">Save Attendance</button>
                    </div>
                </div>

            </form>
        @endif


        <!-- Display Attendance Data Below -->
        @if (isset($attendance))
            <div class="card mt-24">
                <div class="card-body">
                    <h4>Attendance Details for {{ $date }}</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">Student Name</th>
                                <th class="h6 text-gray-300">Email</th>
                                <th class="h6 text-gray-300">Roll No</th>
                                <th class="h6 text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendance as $att)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->student->name }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->student->email }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->student->roll_no }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($att->status) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif


        <!-- New Section: All Attendance Records -->
        @if (isset($allAttendanceRecords) && $allAttendanceRecords->count())
            <div class="card mt-24">
                <div class="card-body">
                    <h4>All Attendance Records (History)</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">Date</th>
                                <th class="h6 text-gray-300">Student Name</th>
                                <th class="h6 text-gray-300">Email</th>
                                <th class="h6 text-gray-300">Roll No</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allAttendanceRecords as $record)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $record->date }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $record->student->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $record->email ?? 'N/A' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $record->roll_no ?? 'N/A' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $record->class->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($record->status) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $allAttendanceRecords->links() }}
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between align-items-center">
                <div>
                    {{ $allAttendanceRecords->links() }}
                </div>
                <div>
                    <button onclick="window.print()" class="btn btn-primary rounded-pill py-9 px-24">
                        Print All Attendance
                    </button>
                </div>
            </div>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const presentAllCheckbox = document.getElementById('presentAll');
                const lateAllCheckbox = document.getElementById('lateAll');
                const absentAllCheckbox = document.getElementById('absentAll');

                const presentRadios = document.querySelectorAll('.present-radio');
                const lateRadios = document.querySelectorAll('.late-radio');
                const absentRadios = document.querySelectorAll('.absent-radio');

                function uncheckOtherHeaders(selected) {
                    if (selected === 'present') {
                        lateAllCheckbox.checked = false;
                        absentAllCheckbox.checked = false;
                    } else if (selected === 'late') {
                        presentAllCheckbox.checked = false;
                        absentAllCheckbox.checked = false;
                    } else if (selected === 'absent') {
                        presentAllCheckbox.checked = false;
                        lateAllCheckbox.checked = false;
                    }
                }

                presentAllCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        presentRadios.forEach(radio => radio.checked = true);
                        uncheckOtherHeaders('present');
                    }
                });

                lateAllCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        lateRadios.forEach(radio => radio.checked = true);
                        uncheckOtherHeaders('late');
                    }
                });

                absentAllCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        absentRadios.forEach(radio => radio.checked = true);
                        uncheckOtherHeaders('absent');
                    }
                });

                const allRadios = document.querySelectorAll('input[type="radio"]');
                allRadios.forEach(radio => {
                    radio.addEventListener('change', () => {
                        presentAllCheckbox.checked = Array.from(presentRadios).every(r => r.checked);
                        lateAllCheckbox.checked = Array.from(lateRadios).every(r => r.checked);
                        absentAllCheckbox.checked = Array.from(absentRadios).every(r => r.checked);
                    });
                });
            });
        </script>

    </div>
@endsection
