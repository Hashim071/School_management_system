@extends('layouts.teacher_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li>
                    <a href="{{ route('teachers.dashboard') }}" class="text-gray-200 fw-normal text-15 hover-text-main-600">
                        Home
                    </a>
                </li>
                <li>
                    <span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span>
                </li>
                <li>
                    <span class="text-main-600 fw-normal text-15">Daily Attendance</span>
                </li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Attendance Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('teachers.student_attendance.search') }}" method="GET" class="search-input-form">
                    <div class="search-input">
                        <label for="date" class="text-gray-600 text-13">Select Date:</label>
                        <input type="date" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="date"
                            value="{{ old('date', $date ?? '') }}" required>
                    </div>

                    <div class="search-input">
                        <label for="class_id" class="text-gray-600 text-13">Select Class & Subject:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="class_id" required>
                            <option value="">Select</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->class->id }}"
                                    @if ($schedule->class->id == old('class_id', $classId)) selected @endif>
                                    {{ $schedule->class->name }} - {{ $schedule->subject->name }}
                                </option>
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

        <!-- If students are available -->
        @if (isset($students) && $students->count())
            <form action="{{ route('teachers.student_attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="class_id" value="{{ $classId }}">
                <input type="hidden" name="schedule_id" value="{{ $selectedSchedule->id }}">

                <input type="hidden" name="date" value="{{ $date }}">

                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th class="text-gray-300">Student Name</th>
                                    <th class="text-gray-300">Email</th>
                                    <th class="text-gray-300">Phone</th>
                                    <th class="text-gray-300">Roll No</th>
                                    <th class="text-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    <tr>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->name }}</span></td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->email }}</span></td>
                                        <td><span
                                                class="h6 mb-0 fw-medium text-gray-300">{{ $student->phone_number }}</span>
                                        </td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->roll_no }}</span>
                                        </td>
                                        <td>
                                            <label>
                                                <input type="radio" name="attendance[{{ $loop->index }}][status]"
                                                    value="present" @if (isset($attendanceStatus[$student->id]) && $attendanceStatus[$student->id] == 'present') checked @endif>
                                                Present
                                            </label>
                                            <label>
                                                <input type="radio" name="attendance[{{ $loop->index }}][status]"
                                                    value="absent" @if (isset($attendanceStatus[$student->id]) && $attendanceStatus[$student->id] == 'absent') checked @endif>
                                                Absent
                                            </label>
                                            <input type="hidden" name="attendance[{{ $loop->index }}][student_id]"
                                                value="{{ $student->id }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="submit" class="btn btn-primary rounded-pill py-9 w-100">Save Attendance</button>
                    </div>
                </div>
            </form>
        @endif

        <!-- Display Attendance Data -->
        @if (isset($attendance) && $attendance->count())
            <div class="card mt-24">
                <div class="card-body">
                    <h4>Attendance Details for {{ $date }}</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th class="text-gray-300">Student Name</th>
                                <th class="text-gray-300">Email</th>
                                <th class="text-gray-300">Phone</th>
                                <th class="text-gray-300">Roll No</th>
                                <th class="text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendance as $att)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->student->name }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->student->email }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $att->student->phone_number }}</span>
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
    </div>
@endsection
