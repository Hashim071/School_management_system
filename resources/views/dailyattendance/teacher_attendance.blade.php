@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Teacher Attendance</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Teacher Attendance Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('teacher_attendance.search') }}" method="GET" class="search-input-form">
                    <div class="search-input">
                        <label for="staff_type" class="text-gray-600 text-13">Select Staff Type:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="staff_type" required>
                            <option value="">Select Staff Type</option>
                            <option value="teacher" @if (old('staff_type') == 'teacher') selected @endif>Teacher</option>
                            <option value="accountant" @if (old('staff_type') == 'accountant') selected @endif>Accountant</option>
                        </select>
                    </div>

                    <div class="search-input">
                        <label for="date" class="text-gray-600 text-13">Select Date:</label>
                        <input type="date" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="date"
                            required>
                    </div>

                    <div class="search-input">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Teacher Attendance Form End -->


        @if (isset($attendance))
            <form action="{{ route('teacher_attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="staff_type" value="{{ $staffType }}">
                <input type="hidden" name="date" value="{{ $date }}">

                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th>Staff Name</th>
                                    <th>Staff Type</th>
                                    <th>Specialization</th>
                                    <th>Email</th> <!-- Added Email column -->
                                    <th>Gender</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff as $member)
                                    <tr>
                                        <td>{{ $member->name }}</td>
                                        <td>{{ ucfirst($member->staff_type) }}</td>

                                        <!-- Specialization: Show specialization if staff is teacher or accountant -->
                                        <td>
                                            @if ($member->staff_type == 'teacher')
                                                {{ $member->teacher->subject_specialization }}
                                            @elseif ($member->staff_type == 'accountant')
                                                {{ $member->accountant->specialization }}
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <!-- Email -->
                                        <td>{{ $member->email }}</td> <!-- Added Email field -->

                                        <!-- Gender -->
                                        <td>{{ ucfirst($member->gender) }}</td>

                                        <!-- Attendance Status -->
                                        <td>
                                            <label>
                                                <input type="radio" name="attendance[{{ $loop->index }}][status]"
                                                    value="present" @if (isset($attendanceStatus[$member->id]) && $attendanceStatus[$member->id] == 'present') checked @endif>
                                                Present
                                            </label>
                                            <label>
                                                <input type="radio" name="attendance[{{ $loop->index }}][status]"
                                                    value="absent" @if (isset($attendanceStatus[$member->id]) && $attendanceStatus[$member->id] == 'absent') checked @endif>
                                                Absent
                                            </label>
                                            <input type="hidden" name="attendance[{{ $loop->index }}][staff_id]"
                                                value="{{ $member->id }}">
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


        <!-- Display Attendance Data Below -->
        @if (isset($attendance))
            <div class="card mt-24">
                <div class="card-body">
                    <h4>Attendance Details for {{ $date }}</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th>Staff Name</th>
                                <th>Staff Type</th>
                                <th>Specialization</th>
                                <th>Email</th> <!-- Added Email column -->
                                <th>Gender</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendance as $att)
                                <tr>
                                    <td>{{ $att->staff->name }}</td>
                                    <td>{{ ucfirst($att->staff->staff_type) }}</td>

                                    <!-- Display Specialization -->
                                    <td>
                                        @if ($att->staff->staff_type == 'teacher')
                                            {{ $att->staff->teacher->subject_specialization }}
                                        @elseif ($att->staff->staff_type == 'accountant')
                                            {{ $att->staff->accountant->specialization }}
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <!-- Display Email -->
                                    <td>{{ $att->staff->email }}</td> <!-- Added Email field -->

                                    <!-- Display Gender -->
                                    <td>{{ ucfirst($att->staff->gender) }}</td>

                                    <!-- Display Status -->
                                    <td>{{ ucfirst($att->status) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
@endsection
