@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Accountants</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addAccountantModal">
                    Add New Accountant
                </button>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Name</th>
                            <th class="h6 text-gray-300">Image</th>
                            <th class="h6 text-gray-300">Email</th>
                            <th class="h6 text-gray-300">Phone</th>
                            <th class="h6 text-gray-300">Birthday</th>
                            <th class="h6 text-gray-300">Address</th>
                            <th class="h6 text-gray-300">Certification</th>
                            <th class="h6 text-gray-300">Specialization</th>
                            <th class="h6 text-gray-300">Experience Years</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accountants as $accountant)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->staff->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->staff->name }}</span></td>
                                <td>
                                    @if ($accountant->staff->image)
                                        <img src="{{ asset('storage/' . $accountant->staff->image) }}" alt="Image"
                                            class="rounded" width="50">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->staff->email }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->staff->phone }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->staff->birthday }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->staff->address }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->certification }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->specialization }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $accountant->experience_years }}</span>
                                </td>
                                <td>
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editAccountantModal{{ $accountant->id }}">
                                        Edit
                                    </button>
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteAccountantModal{{ $accountant->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Accountant Modal -->
                            <div class="modal fade" id="editAccountantModal{{ $accountant->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Accountant</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('accountants.update', $accountant->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="row">
                                                    <!-- Name -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ $accountant->staff->name }}" required>
                                                    </div>
                                                    <!-- Email -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email"
                                                            value="{{ $accountant->staff->email }}" required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Phone -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Phone</label>
                                                        <input type="text" class="form-control" name="phone"
                                                            value="{{ $accountant->staff->phone }}" required>
                                                    </div>
                                                    <!-- Certification -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Certification</label>
                                                        <input type="text" class="form-control" name="certification"
                                                            value="{{ $accountant->certification }}">
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Specialization -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Specialization</label>
                                                        <input type="text" class="form-control" name="specialization"
                                                            value="{{ $accountant->specialization }}">
                                                    </div>
                                                    <!-- Experience Years -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Experience Years</label>
                                                        <input type="number" class="form-control" name="experience_years"
                                                            value="{{ $accountant->experience_years }}" min="0">
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Birthday -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Birthday</label>
                                                        <input type="date" class="form-control" name="birthday"
                                                            value="{{ $accountant->staff->birthday }}" required>
                                                    </div>
                                                    <!-- Gender -->
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Gender</label>
                                                        <select class="form-control" name="gender" required>
                                                            <option value="Male"
                                                                {{ $accountant->staff->gender == 'Male' ? 'selected' : '' }}>
                                                                Male</option>
                                                            <option value="Female"
                                                                {{ $accountant->staff->gender == 'Female' ? 'selected' : '' }}>
                                                                Female</option>
                                                            <option value="Other"
                                                                {{ $accountant->staff->gender == 'Other' ? 'selected' : '' }}>
                                                                Other</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Address -->
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Address</label>
                                                        <textarea class="form-control" name="address">{{ $accountant->staff->address }}</textarea>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <!-- Image Upload -->
                                                    <div class="col-md-12 mb-3">
                                                        <label class="form-label">Profile Image</label><br>
                                                        @if ($accountant->staff->image)
                                                            <img src="{{ asset('storage/' . $accountant->staff->image) }}"
                                                                width="80" class="mb-2 rounded">
                                                        @endif
                                                        <input type="file" class="form-control" name="image"
                                                            accept="image/*">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Accountant</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Accountant Modal -->
                            <div class="modal fade" id="deleteAccountantModal{{ $accountant->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Accountant</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to delete
                                            <strong>{{ $accountant->staff->name }}</strong>?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('accountants.destroy', $accountant->id) }}"
                                                method="POST">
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

    <!-- Add Accountant Modal -->
    <div class="modal fade" id="addAccountantModal" tabindex="-1" aria-labelledby="addAccountantModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Accountant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('accountants.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Phone -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>

                            <!-- Certification -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Certification</label>
                                <input type="text" class="form-control" name="certification" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Specialization -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Specialization</label>
                                <input type="text" class="form-control" name="specialization">
                            </div>

                            <!-- Experience Years -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Experience Years</label>
                                <input type="number" class="form-control" name="experience_years" min="0">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Birthday -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Birthday</label>
                                <input type="date" class="form-control" name="birthday" required>
                            </div>

                            <!-- Gender -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select class="form-control" name="gender" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Address -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" required></textarea>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <!-- Salary -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Salary</label>
                                <input type="number" class="form-control" name="salary" step="0.01" required>
                            </div>

                            <!-- Joining Date -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Joining Date</label>
                                <input type="date" class="form-control" name="joining_date" required>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Profile Image -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-main">Add Accountant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
