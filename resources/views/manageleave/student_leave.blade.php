@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Error Handling -->
        <div class="alert alert-danger" style="display:none;">
            <ul id="error-list">
                <!-- Error messages will be populated here -->
            </ul>
        </div>

        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="#" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Student Leave Request</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Student Leave Request Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form id="leave-request-form" method="POST" action="{{ route('student-leave.store') }}">
                    @csrf

                    <!-- Class Selection -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Class:</label>
                            <select name="class_id" id="class_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Section Selection -->
                        <!-- Section Selection -->
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Section:</label>
                            <select name="section_id" id="section_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Section</option>
                                @foreach ($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <!-- Leave Type Selection -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Leave Type:</label>
                            <select name="leave_type_id" id="leave_type_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Leave Type</option>
                                @foreach ($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType->id }}">{{ $leaveType->leave_type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Applicant Selection -->
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Applicant:</label>
                            <select name="applicant_id" id="applicant_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Applicant</option>
                            </select>
                        </div>
                    </div>

                    <!-- Leave Details -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Leave From:</label>
                            <input type="date" name="leave_from" id="leave_from"
                                class="form-control h6 rounded-4 py-6 px-8" required>
                        </div>

                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Leave To:</label>
                            <input type="date" name="leave_to" id="leave_to" class="form-control h6 rounded-4 py-6 px-8"
                                required>
                        </div>
                    </div>

                    <!-- Leave Reason -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="leave_reason" class="form-label">Leave Reason:</label>
                            <textarea name="leave_reason" id="leave_reason" class="form-control" required style="height: 150px;"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit Leave Request</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Student Leave Request Data -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="mb-4">Student Leave Requests</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Section</th>
                                <th class="h6 text-gray-300">Applicant Name</th>
                                <th class="h6 text-gray-300">Leave Type</th>
                                <th class="h6 text-gray-300">Leave From</th>
                                <th class="h6 text-gray-300">Leave To</th>
                                <th class="h6 text-gray-300">Leave Reason</th>
                                <th class="h6 text-gray-300">Status</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($leaveRequests as $leave)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->id }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->class->name }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->section->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($leave->applicant)->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($leave->leaveType)->leave_type }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_from }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_to }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_reason }}</span>

                                    </td>
                                    <td>
                                        @if ($leave->status == 'pending')
                                            <span class="badge bg-warning text-dark">New</span>
                                        @elseif($leave->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($leave->status == 'declined')
                                            <span class="badge bg-danger">Declined</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($leave->status == 'pending')
                                            <!-- Approve Button -->
                                            <form method="POST"
                                                action="{{ route('student-leave.changeStatus', $leave->id) }}"
                                                style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit"
                                                    class="bg-success-50 text-success-600 py-2 px-14 rounded-pill hover-bg-success-600 hover-text-white">
                                                    Approve
                                                </button>
                                            </form>

                                            <!-- Decline Button -->
                                            <form method="POST"
                                                action="{{ route('student-leave.changeStatus', $leave->id) }}"
                                                style="display:inline-block;">
                                                @csrf
                                                <input type="hidden" name="status" value="declined">
                                                <button type="submit"
                                                    class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white">
                                                    Decline
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Edit Button -->
                                        <button
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editLeaveModal{{ $leave->id }}">
                                            Edit
                                        </button>

                                        <!-- View Button -->
                                        <button type="button"
                                            class="bg-success-50 text-success-600 py-2 px-14 rounded-pill hover-bg-success-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewLeaveModal{{ $leave->id }}">
                                            View
                                        </button>

                                        <!-- Delete Button -->
                                        <button
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#deleteLeaveModal{{ $leave->id }}">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>


        <!-- Edit Leave Modal -->
        @foreach ($leaveRequests as $leave)
            <div class="modal fade" id="editLeaveModal{{ $leave->id }}" tabindex="-1"
                aria-labelledby="editLeaveModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editLeaveModalLabel">Edit Leave Request</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('student-leave.update', $leave->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-gray-600 text-13">Select Class:</label>
                                        <select name="class_id" id="class_id"
                                            class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                            <option value="">Select Class</option>
                                            @foreach ($classes as $class)
                                                <option value="{{ $class->id }}"
                                                    {{ $class->id == $leave->class_id ? 'selected' : '' }}>
                                                    {{ $class->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="text-gray-600 text-13">Select Section:</label>
                                        <select name="section_id" id="section_id"
                                            class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                            <option value="">Select Section</option>
                                            @foreach ($sections as $section)
                                                <option value="{{ $section->id }}"
                                                    {{ $section->id == $leave->section_id ? 'selected' : '' }}>
                                                    {{ $section->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Leave Type -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-gray-600 text-13">Leave Type:</label>
                                        <select name="leave_type_id" id="leave_type_id"
                                            class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                            <option value="">Select Leave Type</option>
                                            @foreach ($leaveTypes as $leaveType)
                                                <option value="{{ $leaveType->id }}"
                                                    {{ $leaveType->id == $leave->leave_type_id ? 'selected' : '' }}>
                                                    {{ $leaveType->leave_type }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-gray-600 text-13">Leave From:</label>
                                        <input type="date" name="leave_from"
                                            class="form-control h6 rounded-4 py-6 px-8" required
                                            value="{{ $leave->leave_from }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="text-gray-600 text-13">Leave To:</label>
                                        <input type="date" name="leave_to" class="form-control h6 rounded-4 py-6 px-8"
                                            required value="{{ $leave->leave_to }}">
                                    </div>
                                </div>

                                <!-- Leave Reason -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="leave_reason" class="form-label">Leave Reason:</label>
                                        <textarea name="leave_reason" id="leave_reason" class="form-control" required style="height: 150px;">{{ $leave->leave_reason }}</textarea>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Delete Leave Modal -->
        @foreach ($leaveRequests as $leave)
            <div class="modal fade" id="deleteLeaveModal{{ $leave->id }}" tabindex="-1"
                aria-labelledby="deleteLeaveModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteLeaveModalLabel">Delete Leave Request</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this leave request?</p>
                            <p><strong>Student Name:</strong> {{ optional($leave->applicant)->name }}</p>
                            <p><strong>Leave Type:</strong> {{ optional($leave->leaveType)->leave_type }}</p>
                        </div>
                        <div class="modal-footer">
                            <form action="{{ route('student-leave.destroy', $leave->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- View Leave Modal -->
        @foreach ($leaveRequests as $leave)
            <div class="modal fade" id="viewLeaveModal{{ $leave->id }}" tabindex="-1"
                aria-labelledby="viewLeaveModalLabel{{ $leave->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white">Detail Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table" id="leaveDetailTable{{ $leave->id }}">
                                <tr>
                                    <th>Applicant Type</th>
                                    <td>Student</td>
                                    <th>Applicant</th>
                                    <td>
                                        {{ optional($leave->applicant)->name }}
                                        [ Class: {{ optional($leave->class)->name }}, Section:
                                        {{ optional($leave->section)->name }}, Roll No:
                                        {{ optional($leave->applicant)->roll_no ?? 'N/A' }} ]
                                    </td>
                                </tr>
                                <tr>
                                    <th>Leave Type</th>
                                    <td>{{ optional($leave->leaveType)->leave_type }}</td>
                                    <th>Application Date</th>
                                    <td>{{ $leave->created_at->format('M d, Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Leave From</th>
                                    <td>{{ \Carbon\Carbon::parse($leave->leave_from)->format('M d, Y') }}</td>
                                    <th>Leave To</th>
                                    <td>{{ \Carbon\Carbon::parse($leave->leave_to)->format('M d, Y') }}</td>
                                </tr>
                                <tr></tr>
                                <tr>
                                    @php
                                        $today = \Carbon\Carbon::today();
                                        $leaveFrom = \Carbon\Carbon::parse($leave->leave_from);
                                        $leaveTo = \Carbon\Carbon::parse($leave->leave_to);

                                        // Total days requested for leave
                                        $totalDays = $leaveFrom->diffInDays($leaveTo) + 1;

                                        // Determine used days based on status and dates
                                        if ($leave->status == 'approved' && $leaveTo->lessThan($today)) {
                                            // Leave is approved and already finished
                                            $usedDays = $totalDays;
                                        } else {
                                            // Ongoing or future leave, show stored leave_used or zero
                                            $usedDays = $leave->leave_used ?? 0;
                                        }
                                    @endphp
                                    <th>Total Leave</th>
                                    <td>{{ $totalDays }} Day(s)</td>
                                    <th>Applied Leave</th>
                                    <td>{{ $leave->apply_leave ?? 'N/A' }} Day(s)</td>
                                </tr>
                                <tr>
                                    <th>Leave Used</th>
                                    <td>{{ $usedDays }} Day(s)</td>
                                    <th>Leave Remaining</th>
                                    <td>{{ $totalDays - $usedDays }} Day(s)</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if ($leave->status == 'new')
                                            <span class="badge bg-warning text-dark">New</span>
                                        @elseif($leave->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($leave->status == 'declined')
                                            <span class="badge bg-danger">Declined</span>
                                        @endif
                                    </td>
                                    <th>Leave Reason</th>
                                    <td>{{ $leave->leave_reason }}</td>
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

    <script>
        $(document).ready(function() {
            // Dynamically populate sections based on selected class
            $('#class_id').change(function() {
                let classId = $(this).val();

                if (classId) {
                    // Fetch sections for selected class
                    $.get('/fetch-sections/' + classId, function(data) {
                        $('#section_id').empty().append('<option value="">Select Section</option>');
                        data.sections.forEach(function(section) {
                            $('#section_id').append('<option value="' + section.id + '">' +
                                section.name + '</option>');
                        });
                    }).fail(function(xhr, status, error) {
                        console.error("Error fetching sections:", error);
                    });

                    // Fetch applicants based on selected class
                    $.get('/fetch-applicants/' + classId, function(data) {
                        $('#applicant_id').empty().append(
                            '<option value="">Select Applicant</option>');
                        data.students.forEach(function(student) {
                            $('#applicant_id').append('<option value="' + student.id +
                                '">' + student.name + '</option>');
                        });
                    }).fail(function(xhr, status, error) {
                        console.error("Error fetching applicants:", error);
                    });
                }
            });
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
@endsection
