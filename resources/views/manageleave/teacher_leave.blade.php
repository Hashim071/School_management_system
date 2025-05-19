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
                <li><span class="text-main-600 fw-normal text-15">Create Teacher Leave Request</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Teacher Leave Request Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form id="leave-request-form" method="POST" action="{{ route('teacher-leave.store') }}">
                    @csrf

                    <!-- Staff Selection -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Staff:</label>
                            <select name="staff_type" id="staff_type"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Staff Type</option>
                                <option value="teacher">Teacher</option>
                                <option value="accountant">Accountant</option>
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

                    <!-- Leave Type -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Leave Type:</label>
                            <select name="leave_type_id" id="leave_type_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Leave Type</option>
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

        <!-- Teacher Leave Request Data -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="mb-4">Teacher Leave Requests</h4>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Staff Name</th>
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
                                    <td>
                                        <span class="h6 mb-0 fw-medium text-gray-300">
                                            {{ ucfirst(optional($leave->staff)->staff_type) }}
                                        </span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($leave->staff)->name }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($leave->leaveType)->leave_type }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_from }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_to }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_reason }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->status }}</span></td>
                                    <td>
                                        <!-- Edit Button -->
                                        <button
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editLeaveModal{{ $leave->id }}">
                                            Edit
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


        @foreach ($leaveRequests as $leave)
            <!-- Edit Leave Modal -->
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
                            <form action="{{ route('teacher-leave.update', $leave->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Staff Selection (Hidden field since staff is already associated) -->
                                <input type="hidden" name="staff_type"
                                    value="{{ optional($leave->staff)->staff_type }}">

                                <!-- Applicant Selection -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="text-gray-600 text-13">Select Applicant:</label>
                                        <select name="applicant_id" id="applicant_id"
                                            class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                            <option value="">Select Applicant</option>

                                            <!-- Check if staff exists and iterate if it's available -->
                                            @if ($leave->staff)
                                                <option value="{{ $leave->staff->id }}"
                                                    {{ $leave->staff->id == old('applicant_id', $leave->staff->id) ? 'selected' : '' }}>
                                                    {{ $leave->staff->name }}
                                                </option>
                                            @else
                                                <option value="">No Staff Found</option>
                                            @endif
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
                                                    {{ $leaveType->id == optional($leave->leaveType)->id ? 'selected' : '' }}>
                                                    {{ $leaveType->leave_type }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Leave Dates -->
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


        @foreach ($leaveRequests as $leave)
        <!-- Delete Leave Modal -->
        <div class="modal fade" id="deleteLeaveModal{{ $leave->id }}" tabindex="-1"
            aria-labelledby="deleteLeaveModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteLeaveModalLabel">Delete Leave Request</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this leave request?</p>
                        <p><strong>Staff Name:</strong> {{ optional($leave->staff)->name }}</p>
                        <p><strong>Leave Type:</strong> {{ optional($leave->leaveType)->leave_type }}</p>
                    </div>
                    <div class="modal-footer">
                        <form action="{{ route('teacher-leave.destroy', $leave->id) }}" method="POST">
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


    </div>

    <script>
        $(document).ready(function() {
            // Dynamically populate applicants based on selected staff type
            $('#staff_type').change(function() {
                let staffType = $(this).val();
                console.log("Selected Staff Type:",
                    staffType); // Debugging log to check selected staff type

                if (staffType) {
                    // Fetch staff
                    $.get('/fetch-staff/' + staffType, function(data) {
                        console.log("Fetched Staff Data:",
                            data); // Debugging log to see the fetched staff data

                        $('#applicant_id').empty().append(
                            '<option value="">Select Applicant</option>'
                        );
                        data.staff.forEach(function(staff) {
                            $('#applicant_id').append('<option value="' + staff.id + '">' +
                                staff.name + '</option>');
                        });
                    }).fail(function(xhr, status, error) {
                        console.error("Error fetching staff:",
                            error); // Debugging log to show any errors in fetching staff
                    });

                    // Fetch leave types
                    $.get('/fetch-leave-types/' + staffType, function(data) {
                        console.log("Fetched Leave Types Data:",
                            data); // Debugging log to see the fetched leave types data

                        $('#leave_type_id').empty().append(
                            '<option value="">Select Leave Type</option>'
                        );
                        data.leaveTypes.forEach(function(leaveType) {
                            $('#leave_type_id').append('<option value="' + leaveType.id +
                                '">' + leaveType.leave_type + '</option>');
                        });
                    }).fail(function(xhr, status, error) {
                        console.error("Error fetching leave types:",
                            error); // Debugging log to show any errors in fetching leave types
                    });
                } else {
                    console.log(
                        "No staff type selected"); // Debugging log to see if no staff type is selected
                }
            });
        });
    </script>
@endsection
