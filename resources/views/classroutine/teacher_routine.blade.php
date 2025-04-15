@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="index.html" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Teacher Routine</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Search Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('teacher_routine.search') }}" method="GET" class="search-input-form">
                    <div class="search-input">
                        <label class="text-gray-600 text-13">Select Class:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="class_id" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @if ($class->id == old('class_id', $classId ?? '')) selected @endif>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-input">
                        <label class="text-gray-600 text-13">Select Subject:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="subject_id" required>
                            <option value="">Select Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @if ($subject->id == old('subject_id', $subjectId ?? '')) selected @endif>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-input">
                        <label class="text-gray-600 text-13">Select Teacher:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="teacher_id" required>
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @if ($teacher->id == old('teacher_id', $teacherId ?? '')) selected @endif>
                                    {{ $teacher->name }}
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
        <!-- Search Form End -->

        @if (isset($routines))
            <div class="card mt-24">
                <div class="card-body">
                    <div id='calendar'></div>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    let calendarEl = document.getElementById('calendar');
                    let calendar = new FullCalendar.Calendar(calendarEl, {
                        initialView: 'timeGridWeek',
                        events: [
                            @foreach ($routines as $routine)
                            {
                                title: '{{ $routine->subject->name }}',
                                start: '{{ \Carbon\Carbon::parse($routine->day . " " . $routine->start_time)->toIso8601String() }}',
                                end: '{{ \Carbon\Carbon::parse($routine->day . " " . $routine->end_time)->toIso8601String() }}',
                            },
                            @endforeach
                        ]
                    });
                    calendar.render();
                });
            </script>
        @endif
    </div>
@endsection
