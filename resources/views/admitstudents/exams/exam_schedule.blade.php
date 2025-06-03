@extends('layouts.student_layout')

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
                <li><a href="{{ route('admitstudents.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Exam Schedule</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->


        <!-- Exam Schedule Display -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="mb-4">Exam Schedule</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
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


                                        <!-- View Button -->
                                        <button type="button"
                                            class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewExamModal{{ $schedule->id }}">
                                            View
                                        </button>
                                    </td>
                                </tr>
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
