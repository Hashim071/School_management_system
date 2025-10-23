@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admitstudents.dashboard') }}" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Submissions</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main btn-sm" data-bs-toggle="modal"
                    data-bs-target="#addSubmissionModal">
                    Add New Submission
                </button>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Class</th>
                            <th class="h6 text-gray-300">Section</th>
                            <th class="h6 text-gray-300">Subject</th>
                            <th class="h6 text-gray-300">Assignment Title</th>
                            <th class="h6 text-gray-300">Submitted By</th>
                            <th class="h6 text-gray-300">Submitted At</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($submissions as $submission)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $submission->id }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $submission->assignment->manageClass->name ?? '-' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $submission->assignment->section->name ?? '-' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $submission->assignment->subject->name ?? '-' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $submission->assignment->title }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $submission->submitted_by }}</span>
                                </td>
                                <td>
                                    <span class="h6 mb-0 fw-medium text-gray-300">
                                        {{ \Carbon\Carbon::parse($submission->submitted_at)->format('Y-m-d --- h:i A') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($submission->file)
                                        <a href="{{ route('admitstudent.submissions.download', $submission->file) }}"
                                            class="btn btn-sm d-inline-flex align-items-center gap-1 rounded-pill px-3 py-2 bg-main-600 text-white hover-bg-secondary-600 hover-text-white">
                                            Download
                                        </a>
                                    @else
                                        <span class="text-muted">No File</span>
                                    @endif

                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editSubmissionModal{{ $submission->id }}">Edit</button>

                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteSubmissionModal{{ $submission->id }}">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Add Submission Modal --}}
    <div class="modal fade" id="addSubmissionModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admitstudent.submissions.store') }}" method="POST" enctype="multipart/form-data"
                class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Assignment</label>
                        <select name="assignment_id" class="form-select" required>
                            <option value="">Select Assignment</option>
                            @foreach ($assignments as $assignment)
                                <option value="{{ $assignment->id }}">{{ $assignment->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Submitted By</label>
                        <input type="text" name="submitted_by" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Submitted At</label>
                        <input type="datetime-local" name="submitted_at" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload File (optional)</label>
                        <input type="file" name="file" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-main">Add Submission</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit & Delete Modals --}}
    @foreach ($submissions as $submission)
        {{-- Edit Modal --}}
        <div class="modal fade" id="editSubmissionModal{{ $submission->id }}" tabindex="-1"
            aria-labelledby="editSubmissionModalLabel{{ $submission->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admitstudent.submissions.update', $submission->id) }}" method="POST"
                    enctype="multipart/form-data" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editSubmissionModalLabel{{ $submission->id }}">Edit Submission</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Assignment</label>
                            <select name="assignment_id" class="form-select" required>
                                @foreach ($assignments as $assignment)
                                    <option value="{{ $assignment->id }}"
                                        {{ $submission->assignment_id == $assignment->id ? 'selected' : '' }}>
                                        {{ $assignment->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Submitted By</label>
                            <input type="text" name="submitted_by" class="form-control"
                                value="{{ $submission->submitted_by }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Submitted At</label>
                            <input type="datetime-local" name="submitted_at" class="form-control"
                                value="{{ \Carbon\Carbon::parse($submission->submitted_at)->format('Y-m-d\TH:i') }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">File (optional)</label>
                            <input type="file" name="file" class="form-control">
                            @if ($submission->file)
                                <a href="{{ asset('storage/uploads/submissions/' . $submission->file) }}" target="_blank"
                                    class="d-block mt-2 text-sm text-primary">
                                    Current File: {{ $submission->file }}
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-main">Update Submission</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Delete Modal --}}
        <div class="modal fade" id="deleteSubmissionModal{{ $submission->id }}" tabindex="-1"
            aria-labelledby="deleteSubmissionModalLabel{{ $submission->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admitstudent.submissions.destroy', $submission->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteSubmissionModalLabel{{ $submission->id }}">
                            Delete Submission
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete the submission by
                        <strong>{{ $submission->submitted_by }}</strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Delete</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
