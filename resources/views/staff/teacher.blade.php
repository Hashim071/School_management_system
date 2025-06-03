@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}" class="text-gray-200 fw-normal text-15 hover-text-main-600">
                            Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">All Teachers</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addTeacherModal">
                    Add New Teacher
                </button>
            </div>
        </div>


        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table id="teacherTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Name</th>
                            <th class="h6 text-gray-300">Image</th>
                            <th class="h6 text-gray-300">Birthday</th>
                            <th class="h6 text-gray-300">Gender</th>
                            <th class="h6 text-gray-300">Address</th>
                            <th class="h6 text-gray-300">Phone</th>
                            <th class="h6 text-gray-300">Email</th>
                            <th class="h6 text-gray-300">Subject Specialization</th>
                            <th class="h6 text-gray-300">Experience</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teachers as $teacher)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->name }}</span></td>
                                <td>
                                    @if ($teacher->staff->image)
                                        <img src="{{ asset('storage/' . $teacher->staff->image) }}" alt="Teacher Image"
                                            class="rounded" width="50">
                                    @else
                                        No Image
                                    @endif
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->birthday }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->gender }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->address }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->phone }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->staff->email }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->subject_specialization }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $teacher->experience_years }}</span>
                                </td>
                                <td>
                                    <!-- Edit Button -->
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editTeacherModal{{ $teacher->id }}">
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteTeacherModal{{ $teacher->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Teacher Modal -->
                            <div class="modal fade" id="editTeacherModal{{ $teacher->id }}" tabindex="-1"
                                aria-labelledby="editTeacherModalLabel{{ $teacher->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg"> <!-- Increased modal width -->
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Teacher</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('teachers.update', $teacher->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <!-- Name -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ $teacher->staff->name }}" required>
                                                    </div>

                                                    <!-- Birthday -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Birthday</label>
                                                        <input type="date" class="form-control" name="birthday"
                                                            value="{{ $teacher->staff->birthday }}" required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Gender -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Gender</label>
                                                        <select class="form-control" name="gender" required>
                                                            <option value="Male"
                                                                {{ $teacher->staff->gender == 'Male' ? 'selected' : '' }}>
                                                                Male</option>
                                                            <option value="Female"
                                                                {{ $teacher->staff->gender == 'Female' ? 'selected' : '' }}>
                                                                Female</option>
                                                            <option value="Other"
                                                                {{ $teacher->staff->gender == 'Other' ? 'selected' : '' }}>
                                                                Other</option>
                                                        </select>
                                                    </div>

                                                    <!-- Phone -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Phone</label>
                                                        <input type="text" class="form-control" name="phone"
                                                            value="{{ $teacher->staff->phone }}" required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Email -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email"
                                                            value="{{ $teacher->staff->email }}" required>
                                                    </div>

                                                    <!-- Salary -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Salary</label>
                                                        <input type="number" class="form-control" name="salary"
                                                            step="0.01" value="{{ $teacher->staff->salary }}"
                                                            required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Joining Date -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Joining Date</label>
                                                        <input type="date" class="form-control" name="joining_date"
                                                            value="{{ $teacher->staff->joining_date }}" required>
                                                    </div>

                                                    <!-- Address -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Address</label>
                                                        <textarea class="form-control" name="address" required>{{ $teacher->staff->address }}</textarea>
                                                    </div>
                                                </div>

                                                <hr> <!-- Separator -->

                                                <h5 class="mb-3">Teacher Details</h5>

                                                <div class="row">
                                                    <!-- Subject Specialization -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Subject Specialization</label>
                                                        <input type="text" class="form-control"
                                                            name="subject_specialization"
                                                            value="{{ $teacher->subject_specialization }}">
                                                    </div>

                                                    <!-- Experience Years -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Experience Years</label>
                                                        <input type="number" class="form-control"
                                                            name="experience_years" min="0"
                                                            value="{{ $teacher->experience_years }}">
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Teacher Image -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Teacher Image</label>
                                                        <input type="file" class="form-control" name="image"
                                                            accept="image/*">
                                                        <!-- Display existing image -->
                                                        @if ($teacher->staff->image)
                                                            <div class="mt-2">
                                                                <img src="{{ asset('storage/images/' . $teacher->staff->image) }}"
                                                                    alt="Teacher Image" class="img-fluid"
                                                                    style="max-width: 100px;">
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Teacher</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Teacher Modal -->
                            <div class="modal fade" id="deleteTeacherModal{{ $teacher->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Teacher</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete <strong>{{ $teacher->staff->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
                {{ $teachers->links() }}
            </div>
        </div>


    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add Teacher Modal -->
    <div class="modal fade" id="addTeacherModal" tabindex="-1" aria-labelledby="addTeacherModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg"> <!-- Increased modal width -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('teachers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>

                            <!-- Birthday -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Birthday</label>
                                <input type="date" class="form-control" name="birthday" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Gender -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-control" name="gender" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>

                            <!-- Salary -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Salary</label>
                                <input type="number" class="form-control" name="salary" step="0.01" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Joining Date -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Joining Date</label>
                                <input type="date" class="form-control" name="joining_date" required>
                            </div>

                            <!-- Address -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" required></textarea>
                            </div>
                        </div>

                        <hr> <!-- Separator -->

                        <h5 class="mb-3">Teacher Details</h5>

                        <div class="row">
                            <!-- Subject Specialization -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subject Specialization</label>
                                <input type="text" class="form-control" name="subject_specialization">
                            </div>

                            <!-- Experience Years -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience Years</label>
                                <input type="number" class="form-control" name="experience_years" min="0">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Teacher Image -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teacher Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-main">Add Teacher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
