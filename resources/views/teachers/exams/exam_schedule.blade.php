@extends('layouts.teacher_layout')

@section('content')
    <div class="dashboard-body">
        @if ($errors->has('error'))
            <div class="alert alert-danger">
                {{ $errors->first('error') }}
            </div>
        @endif

        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('teachers.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Exam Schedule</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Exam Schedule Search Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('teachers.exam.schedule.store') }}" method="POST" class="search-input-form">
                    @csrf
                    <!-- Exam form fields -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Exam:</label>
                            <select name="exam_id" class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Exam</option>
                                @foreach ($exams as $exam)
                                    <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Class:</label>
                            <!-- Class Select (Add ID) -->
                            <select name="class_id" id="class_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Select Subject -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Subject:</label>
                            <!-- Subject Select (Dynamic) -->
                            <select name="subject_id" id="subject_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Subject</option>
                            </select>
                        </div>

                        <!-- Exam Date -->
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Exam Date:</label>
                            <input type="date" name="exam_date" class="form-control h6 rounded-4 py-6 px-8" required>
                        </div>
                    </div>

                    <!-- Time and Room fields -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Start Time:</label>
                            <input type="time" name="start_time" class="form-control h6 rounded-4 py-6 px-8" required>
                        </div>

                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">End Time:</label>
                            <input type="time" name="end_time" class="form-control h6 rounded-4 py-6 px-8" required>
                        </div>
                    </div>

                    <!-- Room Number -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="text-gray-600 text-13">Room Number:</label>
                            <input type="text" name="room_no" class="form-control h6 rounded-4 py-6 px-8" required>
                        </div>
                    </div>

                    <div class="search-input mt-3">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Submit</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Exam Schedule Display -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="mb-4">Exam Schedule</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">#</th>
                                <th class="h6 text-gray-300">Exam</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Subject</th>
                                <th class="h6 text-gray-300">Exam Date</th>
                                <th class="h6 text-gray-300">Start Time</th>
                                <th class="h6 text-gray-300">End Time</th>
                                <th class="h6 text-gray-300">Room No</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($examSchedules as $schedule)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $loop->iteration }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->exam->name }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->class->name }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->subject->name }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->exam_date }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->start_time }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->end_time }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $schedule->room_no }}</span></td>
                                    <td>
                                        <!-- Edit Button -->
                                        <button
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editExamModal{{ $schedule->id }}">
                                            Edit
                                        </button>

                                        <!-- View Button -->
                                        <button type="button"
                                            class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewExamModal{{ $schedule->id }}">
                                            View
                                        </button>

                                        <!-- Delete Button -->
                                        <button
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#deleteExamModal{{ $schedule->id }}">
                                            Delete
                                        </button>
                                    </td>

                                </tr>

                                <!-- Edit Exam Modal -->
                                <div class="modal fade" id="editExamModal{{ $schedule->id }}" tabindex="-1"
                                    aria-labelledby="editExamModalLabel{{ $schedule->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editExamModalLabel{{ $schedule->id }}">Edit
                                                    Exam Schedule</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('teachers.exam.schedule.update', $schedule->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')

                                                    <!-- Exam -->
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="exam_id" class="form-label">Select Exam</label>
                                                            <select name="exam_id" class="form-control" required>
                                                                @foreach ($exams as $exam)
                                                                    <option value="{{ $exam->id }}"
                                                                        {{ $exam->id == $schedule->exam_id ? 'selected' : '' }}>
                                                                        {{ $exam->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Class -->
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="class_id" class="form-label">Select Class</label>
                                                            <select name="class_id"
                                                                id="edit_class_id_{{ $schedule->id }}"
                                                                class="form-control" required>
                                                                <option value="">Select Class</option>
                                                                @foreach ($classes as $class)
                                                                    <option value="{{ $class->id }}"
                                                                        {{ $class->id == $schedule->class_id ? 'selected' : '' }}>
                                                                        {{ $class->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Subject (dynamic) -->
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="subject_id" class="form-label">Select
                                                                Subject</label>
                                                            @php
                                                                $classSubjects = $subjects->where(
                                                                    'class_id',
                                                                    $schedule->class_id,
                                                                );
                                                            @endphp

                                                            <select name="subject_id"
                                                                id="edit_subject_id_{{ $schedule->id }}"
                                                                class="form-control" required>
                                                                @foreach ($classSubjects as $subject)
                                                                    <option value="{{ $subject->id }}"
                                                                        {{ $subject->id == $schedule->subject_id ? 'selected' : '' }}>
                                                                        {{ $subject->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <!-- Exam Date -->
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="exam_date" class="form-label">Exam Date</label>
                                                            <input type="date" name="exam_date" class="form-control"
                                                                value="{{ $schedule->exam_date }}" required>
                                                        </div>
                                                    </div>

                                                    <!-- Start & End Time -->
                                                    <div class="row mb-3">
                                                        <div class="col-6">
                                                            <label for="start_time" class="form-label">Start Time</label>
                                                            <input type="time" name="start_time" class="form-control"
                                                                value="{{ $schedule->start_time }}" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label for="end_time" class="form-label">End Time</label>
                                                            <input type="time" name="end_time" class="form-control"
                                                                value="{{ $schedule->end_time }}" required>
                                                        </div>
                                                    </div>

                                                    <!-- Room No -->
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="room_no" class="form-label">Room Number</label>
                                                            <input type="text" name="room_no" class="form-control"
                                                                value="{{ $schedule->room_no }}" required>
                                                        </div>
                                                    </div>

                                                    <!-- Submit -->
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Update
                                                            Schedule</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <!-- Delete Exam Modal -->
                                <div class="modal fade" id="deleteExamModal{{ $schedule->id }}" tabindex="-1"
                                    aria-labelledby="deleteExamModalLabel{{ $schedule->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="deleteExamModalLabel{{ $schedule->id }}">
                                                    Confirm Deletion</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete this exam schedule?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <form action="{{ route('teachers.exam.schedule.destroy', $schedule->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- View Exam Modal -->
        @foreach ($examSchedules as $schedule)
            <div class="modal fade" id="viewExamModal{{ $schedule->id }}" tabindex="-1"
                aria-labelledby="viewExamModalLabel{{ $schedule->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="viewExamModalLabel{{ $schedule->id }}">Detail
                                Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table" id="examScheduleTable{{ $schedule->id }}">
                                <tr>
                                    <th>School Name</th>
                                    <td>{{ $schedule->exam->school_name ?? 'N/A' }}</td>
                                    <th>Exam Term</th>
                                    <td>{{ $schedule->exam->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Class</th>
                                    <td>{{ $schedule->class->name ?? 'N/A' }}</td>
                                    <th>Subject</th>
                                    <td>{{ $schedule->subject->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Exam Date</th>
                                    <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('d M, Y') }}</td>
                                    <th>Start Time</th>
                                    <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>End Time</th>
                                    <td>{{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}</td>
                                    <th>Room No</th>
                                    <td>{{ $schedule->room_no }}</td>
                                </tr>
                                <tr>
                                    <th>Note</th>
                                    <td colspan="3">{{ $schedule->note ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            {{-- <button type="button" class="btn btn-primary"
                                onclick="printExamSchedule({{ $schedule->id }})">Print</button> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach


        {{-- Add Modal Scrip --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const classSelect = document.getElementById('class_id');
                const subjectSelect = document.getElementById('subject_id');

                classSelect.addEventListener('change', function() {
                    const classId = this.value;

                    subjectSelect.innerHTML = '<option value="">Loading...</option>';

                    fetch(`/admin/get-subjects-by-class/${classId}`)
                        .then(res => res.json())
                        .then(data => {
                            subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                            data.forEach(subject => {
                                const option = document.createElement('option');
                                option.value = subject.id;
                                option.textContent = subject.name;
                                subjectSelect.appendChild(option);
                            });
                        })
                        .catch(() => {
                            subjectSelect.innerHTML = '<option value="">Failed to load subjects</option>';
                        });
                });
            });
        </script>


        {{-- Edit Modal Scrip --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                @foreach ($examSchedules as $schedule)
                    const classSelect{{ $schedule->id }} = document.getElementById(
                        'edit_class_id_{{ $schedule->id }}');
                    const subjectSelect{{ $schedule->id }} = document.getElementById(
                        'edit_subject_id_{{ $schedule->id }}');

                    if (classSelect{{ $schedule->id }}) {
                        classSelect{{ $schedule->id }}.addEventListener('change', function() {
                            const classId = this.value;
                            subjectSelect{{ $schedule->id }}.innerHTML =
                                '<option value="">Loading...</option>';

                            fetch(`/admin/get-subjects-by-class/${classId}`)
                                .then(res => res.json())
                                .then(data => {
                                    subjectSelect{{ $schedule->id }}.innerHTML =
                                        '<option value="">Select Subject</option>';
                                    data.forEach(subject => {
                                        const option = document.createElement('option');
                                        option.value = subject.id;
                                        option.textContent = subject.name;

                                        // Pre-select the correct subject if it matches the old value
                                        if (subject.id == {{ $schedule->subject_id }}) {
                                            option.selected = true;
                                        }

                                        subjectSelect{{ $schedule->id }}.appendChild(option);
                                    });
                                })
                        })
                    }
                @endforeach
            });
        </script>


        {{-- View Button CSS --}}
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
