@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admitstudents.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">View All Assignments</span></li>
                </ul>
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
                            <th class="h6 text-gray-300">Status</th>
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
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->schedule->manageClass->name ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->section->name ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->subject->name ?? 'N/A' }}</span>
                                </td>

                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->assignment_date }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->submission_date }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $assignment->status === 'Active' ? 'success' : 'secondary' }}">
                                        {{ $assignment->status }}
                                    </span>
                                </td>
                                <td>
                                    @if ($assignment->file)
                                        <span class="text-dark fw-semibold">{{ $assignment->file }}</span>
                                    @else
                                        <span class="text-muted">No file</span>
                                    @endif

                                </td>
                                <td>
                                    <button
                                        class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewFileModal{{ $assignment->id }}">
                                        View
                                    </button>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- View Modal --}}
        @foreach ($assignments as $assignment)
            <div class="modal fade" id="viewFileModal{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Assignment File - {{ $assignment->title }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Academic Year</th>
                                    <td>{{ $assignment->assignment_date->format('F Y') }} -
                                        {{ $assignment->submission_date->format('F Y') }}</td>
                                    <th>Title</th>
                                    <td>{{ $assignment->title }}</td>
                                </tr>
                                <tr>
                                    <th>Class</th>
                                    <td>{{ $assignment->manageClass->name }}</td>
                                    <th>Section</th>
                                    <td>{{ $assignment->section->name }}</td>
                                </tr>
                                <tr>
                                    <th>Subject</th>
                                    <td>{{ $assignment->subject->name }}</td>
                                    <th>Assignment</th>
                                    <td>
                                        @if ($assignment->file)
                                            <a href="{{ asset('storage/assignments/' . $assignment->file) }}"
                                                class="btn btn-dark btn-sm" download>
                                                <i class="fas fa-download"></i> Download
                                            </a>
                                        @else
                                            No File Uploaded
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
@endsection
