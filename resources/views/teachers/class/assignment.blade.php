@extends('layouts.teacher_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('teachers.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Assignments</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <div class="position-relative text-gray-500 flex-align gap-4 text-13">
                    <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                        data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                        Add New Assignment
                    </button>
                </div>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Title</th>
                            <th class="h6 text-gray-300">Class</th>
                            <th class="h6 text-gray-300">Section</th>
                            <th class="h6 text-gray-300">Subject</th>
                            <th class="h6 text-gray-300">Assignment Date</th>
                            <th class="h6 text-gray-300">Submission Date</th>
                            <th class="h6 text-gray-300">File</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($assignments as $assignment)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->title }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->schedule->manageClass->name ?? '-' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->section->name ?? '-' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->schedule->subject->name ?? '-' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->assignment_date }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->submission_date }}</span>
                                </td>
                                <td>
                                    @if ($assignment->file)
                                        <a href="{{ asset('storage/assignments/' . $assignment->file) }}" target="_blank"
                                            class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white">
                                            Download File
                                        </a>
                                    @else
                                        <span class="text-muted">No file</span>
                                    @endif
                                </td>

                                <td>
                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editAssignmentModal{{ $assignment->id }}">
                                        Edit
                                    </button>

                                    <button type="button"
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteAssignmentModal{{ $assignment->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Modals -->
        @foreach ($assignments as $assignment)
            <div class="modal fade" id="editAssignmentModal{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('teacher.assignments.update', $assignment->id) }}" method="POST"
                        enctype="multipart/form-data" class="modal-content">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Assignment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $assignment->title }}"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Schedule (Class - Subject - Day)</label>
                                <select name="schedule_id" class="form-select" required>
                                    <option value="">Select Schedule</option>
                                    @foreach ($schedules as $schedule)
                                        <option value="{{ $schedule->id }}"
                                            {{ $assignment->schedule_id == $schedule->id ? 'selected' : '' }}>
                                            {{ $schedule->manageClass->name }} - {{ $schedule->subject->name }}
                                            ({{ $schedule->day }} {{ $schedule->start_time }} -
                                            {{ $schedule->end_time }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Section</label>
                                <select name="section_id" class="form-select" required>
                                    <option value="">Select Section</option>
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}"
                                            {{ $assignment->section_id == $section->id ? 'selected' : '' }}>
                                            {{ $section->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Assignment Date</label>
                                <input type="date" name="assignment_date" class="form-control"
                                    value="{{ $assignment->assignment_date }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Submission Date</label>
                                <input type="date" name="submission_date" class="form-control"
                                    value="{{ $assignment->submission_date }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload File</label>
                                <input type="file" name="file" class="form-control"
                                    accept=".pdf,.doc,.docx,.jpg,.png">
                                @if ($assignment->file)
                                    <a href="{{ asset('storage/assignments/' . $assignment->file) }}" target="_blank"
                                        class="d-block mt-2">Current File: {{ $assignment->file }}</a>
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- Delete Modals -->
        @foreach ($assignments as $assignment)
            <div class="modal fade" id="deleteAssignmentModal{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ route('teacher.assignments.destroy', $assignment->id) }}" method="POST"
                        class="modal-content">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header">
                            <h5 class="modal-title">Delete Assignment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete <strong>{{ $assignment->title }}</strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- Add Assignment Modal -->
        <div class="modal fade" id="addAssignmentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('teacher.assignments.store') }}" method="POST" enctype="multipart/form-data"
                    class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Assignment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Schedule (Class - Subject - Day)</label>
                            <select name="schedule_id" class="form-select" required>
                                <option value="">Select Schedule</option>
                                @foreach ($schedules as $schedule)
                                    <option value="{{ $schedule->id }}">
                                        {{ $schedule->manageClass->name }} - {{ $schedule->subject->name }}
                                        ({{ $schedule->day }} {{ $schedule->start_time }} - {{ $schedule->end_time }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Section</label>
                            <select name="section_id" class="form-select" required>
                                <option value="">Select Section</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Assignment Date</label>
                            <input type="date" name="assignment_date" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Submission Date</label>
                            <input type="date" name="submission_date" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload File</label>
                            <input type="file" name="file" class="form-control"
                                accept=".pdf,.doc,.docx,.jpg,.png">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-main">Add Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
