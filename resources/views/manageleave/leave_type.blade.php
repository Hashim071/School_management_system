@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Manage Leave Types</span></li>
            </ul>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addLeaveTypeModal">
                    Add New Leave Type
                </button>
            </div>
        </div>
        <!-- Breadcrumb End -->

        <!-- Leave Types Table -->
        <div class="card mt-24">
            <div class="card-body">
                <h4 class="h4 text-gray-300">Existing Leave Types</h4>
                <table class="table mt-4">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Applicant Type</th>
                            <th class="h6 text-gray-300">Leave Type</th>
                            <th class="h6 text-gray-300">Total Leave</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($leaveTypes as $leaveType)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $loop->iteration }}</span></td>
                                <td>
                                    <span class="h6 mb-0 fw-medium text-gray-300">
                                        @if ($leaveType->staff)
                                            {{ ucfirst($leaveType->staff->staff_type) }}
                                        @elseif ($leaveType->admitStudent)
                                            Student
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leaveType->leave_type }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $leaveType->total_leave }}</span></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <!-- Edit Button -->
                                        <button type="button"
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editLeaveTypeModal{{ $leaveType->id }}">
                                            Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteLeaveTypeModal{{ $leaveType->id }}">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Leave Type Modal -->
                            <div class="modal fade" id="editLeaveTypeModal{{ $leaveType->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('leave-type.update', $leaveType->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Leave Type</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="staff_type" class="form-label">Applicant Type:</label>
                                                    <select name="staff_type" class="form-control" required>
                                                        <option value="teacher"
                                                            {{ $leaveType->staff_id && $leaveType->staff->staff_type == 'teacher' ? 'selected' : '' }}>
                                                            Teacher</option>
                                                        <option value="accountant"
                                                            {{ $leaveType->staff_id && $leaveType->staff->staff_type == 'accountant' ? 'selected' : '' }}>
                                                            Accountant</option>
                                                        <option value="admit_student"
                                                            {{ $leaveType->admit_student_id ? 'selected' : '' }}>Student
                                                        </option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="leave_type" class="form-label">Leave Type</label>
                                                    <input type="text" name="leave_type" class="form-control"
                                                        value="{{ $leaveType->leave_type }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="total_leave" class="form-label">Total Leave</label>
                                                    <input type="number" name="total_leave" class="form-control"
                                                        value="{{ $leaveType->total_leave }}" required>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            <!-- Delete Leave Type Modal -->
                            <div class="modal fade" id="deleteLeaveTypeModal{{ $leaveType->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content border-0 rounded-3">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Delete Leave Type</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('leave-type.destroy', $leaveType->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <div class="modal-body">
                                                <p class="mb-0">Are you sure you want to delete <strong
                                                        class="text-danger">{{ $leaveType->leave_type }}</strong>?</p>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

        <!-- Add Leave Type Modal -->
        <div class="modal fade" id="addLeaveTypeModal" tabindex="-1" aria-labelledby="addLeaveTypeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('leave-type.store') }}" method="POST">
                        @csrf

                        <div class="modal-header">
                            <h5 class="modal-title" id="addLeaveTypeModalLabel">Create New Leave Type</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="search-input">
                                        <label for="staff_type" class="text-gray-600 text-13">Applicant Type:</label>
                                        <select id="staff_type" name="staff_type"
                                            class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                            <option value="">Select Type</option>
                                            <option value="teacher">Teacher</option>
                                            <option value="accountant">Accountant</option>
                                            <option value="admit_student">Student</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="search-input">
                                        <label for="leave_type" class="text-gray-600 text-13">Leave Type:</label>
                                        <input type="text" name="leave_type" class="form-control" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="search-input">
                                        <label for="total_leave" class="text-gray-600 text-13">Total Leave:</label>
                                        <input type="number" name="total_leave" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
