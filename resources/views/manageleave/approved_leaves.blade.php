@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Approved Leaves</span></li>
            </ul>
            <div class="flex-align gap-8 flex-wrap">
                <a href="{{ route('student-leave.index') }}" class="btn btn-secondary btn-sm px-24 py-12">
                    Back to All Leaves
                </a>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Approved Leaves Table -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="h4 text-gray-300">Approved Leaves</h4>
                <table class="table mt-4">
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
                            <th class="h6 text-gray-300">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($leaveRequests as $leave)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->class->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->section->name }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ optional($leave->applicant)->name }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ optional($leave->leaveType)->leave_type }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_from }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_to }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leave->leave_reason }}</span></td>
                                <td><span class="badge bg-success">Approved</span></td>

                                <td>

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

                <!-- View Leave Modal -->
                @foreach ($leaveRequests as $leave)
                    <!-- Your existing modal code here -->
                    <div class="modal fade" id="viewLeaveModal{{ $leave->id }}" tabindex="-1"
                        aria-labelledby="viewLeaveModalLabel{{ $leave->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content bg-dark text-white">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="viewLeaveModalLabel{{ $leave->id }}">
                                        Leave Details (ID: {{ $leave->id }})
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-borderless text-white">
                                        <tbody>
                                            <tr>
                                                <th>Class</th>
                                                <td>{{ $leave->class->name }}</td>
                                                <th>Section</th>
                                                <td>{{ $leave->section->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Applicant Name</th>
                                                <td>{{ optional($leave->applicant)->name }}</td>
                                                <th>Leave Type</th>
                                                <td>{{ optional($leave->leaveType)->leave_type }}</td>
                                            </tr>
                                            <tr>
                                                <th>Leave From</th>
                                                <td>{{ $leave->leave_from }}</td>
                                                <th>Leave To</th>
                                                <td>{{ $leave->leave_to }}</td>
                                            </tr>
                                            <tr>
                                                <th>Leave Reason</th>
                                                <td colspan="3">{{ $leave->leave_reason }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td colspan="3">
                                                    @if ($leave->status == 'new')
                                                        <span class="badge bg-warning text-dark">New</span>
                                                    @elseif ($leave->status == 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                    @elseif ($leave->status == 'declined')
                                                        <span class="badge bg-danger">Declined</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary px-4"
                                        data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


                <!-- Delete Leave Modal -->
                @foreach ($leaveRequests as $leave)
                    <!-- Delete Leave Modal -->
                    <div class="modal fade" id="deleteLeaveModal{{ $leave->id }}" tabindex="-1"
                        aria-labelledby="deleteLeaveModalLabel{{ $leave->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content bg-dark text-white">
                                <div class="modal-header">
                                    <h5 class="modal-title text-white" id="deleteLeaveModalLabel{{ $leave->id }}">
                                        Delete Leave Request
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete the leave request by
                                    <strong>{{ optional($leave->applicant)->name }}</strong> from
                                    <strong>{{ $leave->leave_from }}</strong> to
                                    <strong>{{ $leave->leave_to }}</strong>?
                                </div>
                                <div class="modal-footer">
                                    <form action="{{ route('student-leave.destroy', $leave->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-secondary px-4"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger px-4">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </div>
@endsection
