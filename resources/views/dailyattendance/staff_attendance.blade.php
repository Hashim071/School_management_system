@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Staff Attendance</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <div class="mb-3">
            <a href="{{ route('staff_attendance.all') }}" class="btn btn-secondary rounded-pill py-9 px-24">
                View All Attendance Records
            </a>
        </div>


        <!-- Teacher Attendance Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('staff_attendance.search') }}" method="GET" class="search-input-form">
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
            <form action="{{ route('staff_attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="staff_type" value="{{ $staffType }}">
                <input type="hidden" name="date" value="{{ $date }}">

                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th class="h6 text-gray-300">Staff Name</th>
                                    <th class="h6 text-gray-300">Staff Type</th>
                                    <th class="h6 text-gray-300">Specialization</th>
                                    <th class="h6 text-gray-300">Email</th>
                                    <th class="h6 text-gray-300">Gender</th>
                                    <th class="h6 text-gray-300">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($staff as $member)
                                    <tr>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $member->name }}</span></td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($member->staff_type) }}</span></td>
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">
                                            @if ($member->staff_type == 'teacher')
                                                {{ $member->teacher->subject_specialization }}
                                            @elseif ($member->staff_type == 'accountant')
                                                {{ $member->accountant->specialization }}
                                            @else
                                                N/A
                                            @endif
                                        </span></td>

                                        <!-- Email -->
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $member->email }}</span></td> <!-- Added Email field -->

                                        <!-- Gender -->
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($member->gender) }}</span></td>

                                        <!-- Attendance Status -->
                                        <td><span class="h6 mb-0 fw-medium text-gray-300">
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
                                                value="{{ $member->id }}"></span>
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
                    <h4 class="text-gray-300">Attendance Details for {{ $date }}</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">Staff Name</th>
                                <th class="h6 text-gray-300">Staff Type</th>
                                <th class="h6 text-gray-300">Specialization</th>
                                <th class="h6 text-gray-300">Email</th>
                                <th class="h6 text-gray-300">Gender</th>
                                <th class="h6 text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendance as $att)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->staff->name }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($att->staff->staff_type) }}</span></td>

                                    <!-- Display Specialization -->
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">
                                        @if ($att->staff->staff_type == 'teacher')
                                            {{ $att->staff->teacher->subject_specialization }}
                                        @elseif ($att->staff->staff_type == 'accountant')
                                            {{ $att->staff->accountant->specialization }}
                                        @else
                                            N/A
                                        @endif
                                    </span></td>

                                    <!-- Display Email -->
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->staff->email }}</span></td> <!-- Added Email field -->

                                    <!-- Display Gender -->
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($att->staff->gender) }}</span></td>

                                    <!-- Display Status -->
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($att->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif


        @if (isset($allAttendanceRecords) && $allAttendanceRecords->count())
            <form method="GET" action="{{ route('staff_attendance.all') }}" class="mb-4 d-flex gap-3 align-items-center">

                 {{-- Filter staff --}}
                <label for="staff_type" class="text-gray-500 text-13 mb-0">Filter by Staff Type:</label>
                <select name="staff_type" id="staff_type" class="form-control form-select h6 rounded-4 py-6 px-8"
                    style="width: 200px;">
                    <option value="">All Staff Types</option>
                    <option value="teacher" {{ ($staffType ?? '') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                    <option value="accountant" {{ ($staffType ?? '') == 'accountant' ? 'selected' : '' }}>Accountant
                    </option>
                </select>
                <button type="submit" class="btn btn-main rounded-pill py-9 px-24">Filter</button>
            </form>

            <div class="card mt-24">
                <div class="card-body">
                    <h4 class="text-gray-300">All Staff Attendance Records (History)</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">Date</th>
                                <th class="h6 text-gray-300">Staff Name</th>
                                <th class="h6 text-gray-300">Staff Type</th>
                                <th class="h6 text-gray-300">Specialization</th>
                                <th class="h6 text-gray-300">Email</th>
                                <th class="h6 text-gray-300">Gender</th>
                                <th class="h6 text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($allAttendanceRecords as $record)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $record->date }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $record->staff->name ?? 'N/A' }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($record->staff->staff_type ?? 'N/A') }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">
                                        @if ($record->staff && $record->staff->staff_type == 'teacher')
                                            {{ $record->staff->teacher->subject_specialization ?? 'N/A' }}
                                        @elseif($record->staff && $record->staff->staff_type == 'accountant')
                                            {{ $record->staff->accountant->specialization ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    </span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $record->staff->email ?? 'N/A' }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($record->staff->gender ?? 'N/A') }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($record->status) }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $allAttendanceRecords->links() }}
                    </div>
                </div>
            </div>
        @endif


    </div>
@endsection
