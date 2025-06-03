@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">All Staff</span></li>
                </ul>
            </div>
            {{-- <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addStaffModal">
                    Add New Staff
                </button>
            </div> --}}
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Name</th>
                            <th class="h6 text-gray-300">Image</th>
                            <th class="h6 text-gray-300">Gender</th>
                            <th class="h6 text-gray-300">Staff Type</th>
                            <th class="h6 text-gray-300">Specialization</th>
                            <th class="h6 text-gray-300">Experience</th>
                            <th class="h6 text-gray-300">Joining Date</th>
                            {{-- <th class="h6 text-gray-300">Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staff as $staffMember)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $staffMember->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $staffMember->name }}</span></td>
                                <td>
                                    @if ($staffMember->image)
                                        <img src="{{ asset('storage/' . $staffMember->image) }}" alt="Image"
                                            class="rounded" width="50">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $staffMember->gender }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($staffMember->staff_type) }}</span>
                                </td>

                                @if ($staffMember->staff_type == 'teacher')
                                    <td>
                                        <span class="h6 mb-0 fw-medium text-gray-300">
                                            @if ($staffMember->teacher)
                                                {{ $staffMember->teacher->subject_specialization }}
                                            @else
                                                N/A
                                            @endif
                                        </span>
                                    </td>

                                    <td>
                                        <span class="h6 mb-0 fw-medium text-gray-300">
                                            {{ optional($staffMember->teacher)->experience_years ? $staffMember->teacher->experience_years . ' years' : 'N/A' }}
                                        </span>
                                    </td>
                                @elseif ($staffMember->staff_type == 'accountant')
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $staffMember->accountant->specialization }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $staffMember->accountant->experience_years }}
                                            years</span></td>
                                @else
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">N/A</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">N/A</span></td>
                                @endif

                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $staffMember->joining_date->format('d M, Y') }}</span>
                                </td>

                                {{-- <td>
                                    <!-- Edit Button -->
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editStaffModal{{ $staffMember->id }}">
                                        Edit
                                    </button>
                                    <!-- Delete Button -->
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteStaffModal{{ $staffMember->id }}">
                                        Delete
                                    </button>
                                </td> --}}
                            </tr>

                            <!-- Edit Staff Modal -->
                            {{-- <div class="modal fade" id="editStaffModal{{ $staffMember->id }}" tabindex="-1" aria-labelledby="editStaffModalLabel{{ $staffMember->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editStaffModalLabel{{ $staffMember->id }}">Edit Staff</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('staff.update', $staffMember->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <!-- Input Fields for Edit -->
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Staff Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" value="{{ $staffMember->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="staff_type" class="form-label">Staff Type</label>
                                                    <select class="form-select" id="staff_type" name="staff_type" required>
                                                        <option value="teacher" {{ $staffMember->staff_type == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                                        <option value="accountant" {{ $staffMember->staff_type == 'accountant' ? 'selected' : '' }}>Accountant</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="gender" class="form-label">Gender</label>
                                                    <select class="form-select" id="gender" name="gender" required>
                                                        <option value="Male" {{ $staffMember->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                        <option value="Female" {{ $staffMember->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                                        <option value="Other" {{ $staffMember->gender == 'Other' ? 'selected' : '' }}>Other</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="joining_date" class="form-label">Joining Date</label>
                                                    <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ $staffMember->joining_date->format('Y-m-d') }}" required>
                                                </div>
                                                <!-- Teacher/Accountant Specific Fields -->
                                                @if ($staffMember->staff_type == 'teacher')
                                                    <div class="mb-3">
                                                        <label for="subject_specialization" class="form-label">Subject Specialization</label>
                                                        <input type="text" class="form-control" id="subject_specialization" name="subject_specialization" value="{{ $staffMember->teacher->subject_specialization }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="experience_years" class="form-label">Experience Years</label>
                                                        <input type="number" class="form-control" id="experience_years" name="experience_years" value="{{ $staffMember->teacher->experience_years }}">
                                                    </div>
                                                @elseif ($staffMember->staff_type == 'accountant')
                                                    <div class="mb-3">
                                                        <label for="specialization" class="form-label">Specialization</label>
                                                        <input type="text" class="form-control" id="specialization" name="specialization" value="{{ $staffMember->accountant->specialization }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="experience_years" class="form-label">Experience Years</label>
                                                        <input type="number" class="form-control" id="experience_years" name="experience_years" value="{{ $staffMember->accountant->experience_years }}">
                                                    </div>
                                                @endif
                                                <!-- Image Upload Section -->
                                                <div class="mb-3">
                                                    <label for="image" class="form-label">Upload Image</label>
                                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                                    @if ($staffMember->image)
                                                        <div class="mt-2">
                                                            <img src="{{ asset('storage/' . $staffMember->image) }}" alt="Current Image" class="img-fluid" style="max-width: 100px;">
                                                            <small class="text-muted">Current Image</small>
                                                        </div>
                                                    @else
                                                        <span class="text-muted">No image uploaded</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Staff</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div> --}}


                            <!-- Delete Staff Modal -->
                            {{-- <div class="modal fade" id="deleteStaffModal{{ $staffMember->id }}" tabindex="-1"
                                aria-labelledby="deleteStaffModalLabel{{ $staffMember->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteStaffModalLabel{{ $staffMember->id }}">
                                                Delete Staff</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('staff.destroy', $staffMember->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-body">
                                                <p>Are you sure you want to delete
                                                    <strong>{{ $staffMember->name }}</strong>?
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
                            </div> --}}
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $staff->links() }}
            </div>
        </div>


        <!-- Add Staff Modal -->
        {{-- <div class="modal fade" id="addStaffModal" tabindex="-1" aria-labelledby="addStaffModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addStaffModalLabel">Add New Staff</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('staff.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Staff Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="staff_type" class="form-label">Staff Type</label>
                                <select class="form-select" id="staff_type" name="staff_type" required>
                                    <option value="teacher">Teacher</option>
                                    <option value="accountant">Accountant</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select" id="gender" name="gender" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="joining_date" class="form-label">Joining Date</label>
                                <input type="date" class="form-control" id="joining_date" name="joining_date"
                                    required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Staff</button>
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}

    </div>
@endsection
