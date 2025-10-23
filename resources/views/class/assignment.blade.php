@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="#" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Assignments</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12" data-bs-toggle="modal"
                    data-bs-target="#addAssignmentModal">Add New Assignment</button>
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
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->schedule && $assignment->schedule->class ? $assignment->schedule->class->name : '—' }}
                                </span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->section ? $assignment->section->name : '—' }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->schedule && $assignment->schedule->subject ? $assignment->schedule->subject->name : '—' }}
                                </span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->assignment_date->format('Y-m-d') }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $assignment->submission_date->format('Y-m-d') }}</span></td>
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
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editAssignmentModal{{ $assignment->id }}">
                                        Edit
                                    </button>

                                    <button
                                        class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewFileModal{{ $assignment->id }}">
                                        View
                                    </button>

                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteAssignmentModal{{ $assignment->id }}">
                                        Delete
                                    </button>
                                </td>

                            </tr>

                            <!-- Edit Assignment Modal -->
                            @foreach ($assignments as $assignment)
                                <div class="modal fade" id="editAssignmentModal{{ $assignment->id }}" tabindex="-1"
                                    aria-labelledby="editAssignmentModalLabel{{ $assignment->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <form action="{{ route('assignments.update', $assignment->id) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Assignment</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" name="title" class="form-control"
                                                            value="{{ $assignment->title }}" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Schedule</label>
                                                        <select name="schedule_id" id="schedule_id{{ $assignment->id }}"
                                                            class="form-select" required>
                                                            <option value="">Select Schedule</option>
                                                            @foreach ($schedules as $schedule)
                                                                <option value="{{ $schedule->id }}"
                                                                    {{ $assignment->schedule_id == $schedule->id ? 'selected' : '' }}>
                                                                    {{ $schedule->class->name ?? '' }} -
                                                                    {{ $schedule->subject->name ?? '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Section</label>
                                                        <select name="section_id" id="section_id{{ $assignment->id }}"
                                                            class="form-select" required>
                                                            @foreach ($sections->where('class_id', $assignment->schedule->class_id) as $section)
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
                                                        <label class="form-label">File</label>
                                                        <input type="file" name="file" class="form-control">
                                                        @if ($assignment->file)
                                                            <small class="text-muted">Current:
                                                                {{ $assignment->file }}</small>
                                                        @endif
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-select">
                                                            <option value="Active"
                                                                {{ $assignment->status == 'Active' ? 'selected' : '' }}>
                                                                Active</option>
                                                            <option value="Inactive"
                                                                {{ $assignment->status == 'Inactive' ? 'selected' : '' }}>
                                                                Inactive</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-success">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach



                            {{-- Delete Modal --}}
                            @foreach ($assignments as $assignment)
                                <!-- Delete Assignment Modal -->
                                <div class="modal fade" id="deleteAssignmentModal{{ $assignment->id }}" tabindex="-1"
                                    aria-labelledby="deleteAssignmentModalLabel{{ $assignment->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="deleteAssignmentModalLabel{{ $assignment->id }}">Delete Assignment
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('assignments.destroy', $assignment->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete
                                                        <strong>{{ $assignment->title }}</strong>?
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Assignment Modal -->
        <div class="modal fade" id="addAssignmentModal" tabindex="-1" aria-labelledby="addAssignmentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-md-lg">
                <div class="modal-content">
                    <form action="{{ route('assignments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Add Assignment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Schedule</label>
                                <select name="schedule_id" id="schedule_id_add" class="form-select" required>
                                    <option value="">Select Schedule</option>
                                    @foreach ($schedules as $schedule)
                                        <option value="{{ $schedule->id }}">
                                            {{ $schedule->class->name ?? '' }} - {{ $schedule->subject->name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- <div class="mb-3">
                                <label class="form-label">Section</label>
                                <select name="section_id" id="section_id_add" class="form-select" required>
                                    <option value="">Select Section</option>
                                </select>
                            </div> --}}

                            <div class="mb-3">
                                <label class="form-label">Assignment Date</label>
                                <input type="date" name="assignment_date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Submission Date</label>
                                <input type="date" name="submission_date" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">File</label>
                                <input type="file" name="file" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <script>
            $(document).ready(function() {
                $('#add_class_id').on('change', function() {
                    var classId = $(this).val();

                    // Clear previous values
                    $('#add_section_id').html('<option value="">Select Section</option>');
                    $('#add_subject_id').html('<option value="">Select Subject</option>');

                    if (classId) {
                        // Load sections
                        $.get('{{ url('admin/assignments/get-sections') }}/' + classId, function(data) {
                            $.each(data, function(index, section) {
                                $('#add_section_id').append('<option value="' + section.id +
                                    '">' + section.name + '</option>');
                            });
                        });

                        // Load subjects
                        $.get('/admin/assignments/get-subjects/' + classId, function(data) {
                            $.each(data, function(index, subject) {
                                $('#add_subject_id').append('<option value="' + subject.id +
                                    '">' + subject.name + '</option>');
                            });
                        });
                    }
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                // Add Modal
                $('#schedule_id_add').on('change', function() {
                    var scheduleId = $(this).val();
                    var sectionSelect = $('#section_id_add');
                    sectionSelect.html('<option value="">Select Section</option>');

                    if (scheduleId) {
                        $.get('/admin/assignments/get-sections/' + scheduleId, function(data) {
                            $.each(data, function(index, section) {
                                sectionSelect.append('<option value="' + section.id + '">' +
                                    section.name + '</option>');
                            });
                        });
                    }
                });

                // Edit Modals
                $('select[id^="schedule_id"]').on('change', function() {
                    var scheduleId = $(this).val();
                    var targetId = $(this).attr('id').replace('schedule_id', 'section_id');
                    var sectionSelect = $('#' + targetId);
                    sectionSelect.html('<option value="">Select Section</option>');

                    if (scheduleId) {
                        $.get('/admin/assignments/get-sections/' + scheduleId, function(data) {
                            $.each(data, function(index, section) {
                                sectionSelect.append('<option value="' + section.id + '">' +
                                    section.name + '</option>');
                            });
                        });
                    }
                });
            });
        </script>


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
