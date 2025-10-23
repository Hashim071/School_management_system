@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admitstudents.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">My Attendance</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Attendance Filter Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('student_attendance.index') }}" method="GET" class="search-input-form">
                    <div class="search-input">
                        <label for="date" class="text-gray-600 text-13">Select Date:</label>
                        <input type="date" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="date"
                            value="{{ $date }}">
                    </div>

                    <div class="search-input">
                        <label for="subject_id" class="text-gray-600 text-13">Select Subject:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="subject_id">
                            <option value="">All Subjects</option>
                            @foreach ($subjects as $sub)
                                <option value="{{ $sub->id }}" {{ $subjectId == $sub->id ? 'selected' : '' }}>
                                    {{ $sub->name }}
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


        <!-- Attendance Records -->
        @if (isset($attendance) && $attendance->count() > 0)
            <div class="card mt-24">
                <div class="card-body">
                    <h4>Attendance Records {{ $date ? 'for ' . $date : '' }}</h4>
                    <table class="table mt-4">
                        <thead>
                            <tr>
                                <th class="text-gray-300">Date</th>
                                <th class="text-gray-300">Name</th>
                                <th class="text-gray-300">Subject</th>
                                <th class="text-gray-300">Email</th>
                                <th class="text-gray-300">Phone</th>
                                <th class="text-gray-300">Roll No</th>
                                <th class="text-gray-300">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendance as $att)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $att->date }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->name }}</span></td>
                                    <td>
                                        <span class="h6 mb-0 fw-medium">
                                            <span
                                                class="text-main-600 fw-bold">{{ $att->schedule?->subject?->name ?? 'N/A' }}</span>
                                            -
                                            <span class="text-gray-300">{{ $att->schedule?->class?->name ?? 'N/A' }}</span>
                                            <span class="text-gray-500 fst-italic">
                                                ({{ \Carbon\Carbon::parse($att->schedule?->start_time)->format('h:i A') }}
                                                -
                                                {{ \Carbon\Carbon::parse($att->schedule?->end_time)->format('h:i A') }})
                                            </span>
                                        </span>
                                    </td>

                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->email }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->phone_number }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->roll_no }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($att->status) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <p class="text-gray-500 mt-4">No attendance records found.</p>
        @endif
    </div>
@endsection
