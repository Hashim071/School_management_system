@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Admit Students</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <div class="position-relative text-gray-500 flex-align gap-4 text-13">
                    <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                        data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        Admit New Student
                    </button>
                </div>
            </div>
        </div>


        <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card overflow-hidden">
                <div class="card-body p-0 overflow-x-auto">
                    <table id="studentTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Image</th>
                                <th class="h6 text-gray-300">Name</th>
                                <th class="h6 text-gray-300">Guardian</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Section</th>
                                <th class="h6 text-gray-300">Roll No</th>
                                <th class="h6 text-gray-300">Birthday</th>
                                <th class="h6 text-gray-300">Gender</th>
                                <th class="h6 text-gray-300">Phone</th>
                                <th class="h6 text-gray-300">Email</th>
                                <th class="h6 text-gray-300">Address</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->id }}</span></td>
                                    <td>
                                        @if ($student->image)
                                            <img src="{{ asset('storage/' . $student->image) }}" alt="Student Image"
                                                style="height: 60px; width: 60px; object-fit: cover;"
                                                class="rounded-circle">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->name }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->guardian }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $student->manageClass->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $student->manageSection->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->roll_no }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ \Carbon\Carbon::parse($student->birthday)->format('Y-m-d') }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->gender }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->phone_number }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->email }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->address }}</span></td>
                                    <td>
                                        <button type="button"
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editStudentModal{{ $student->id }}">
                                            Edit
                                        </button>

                                        <button type="button"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#deleteStudentModal{{ $student->id }}">
                                            Delete
                                        </button>

                                        <button type="button"
                                            class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewStudentModal{{ $student->id }}">
                                            View
                                        </button>
                                    </td>
                                </tr>

                                <!-- View Modal -->
                                <div class="modal fade" id="viewStudentModal{{ $student->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Student Profile</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Name:</strong> {{ $student->name }}</p>
                                                <p><strong>Guardian:</strong> {{ $student->guardian }}</p>
                                                <p><strong>Class:</strong> {{ $student->manageClass->name ?? 'N/A' }}</p>
                                                <p><strong>Section:</strong> {{ $student->manageSection->name ?? 'N/A' }}
                                                </p>
                                                <p><strong>Roll No:</strong> {{ $student->roll_no }}</p>
                                                <p><strong>Birthday:</strong> {{ $student->birthday }}</p>
                                                <p><strong>Gender:</strong> {{ $student->gender }}</p>
                                                <p><strong>Phone:</strong> {{ $student->phone_number }}</p>
                                                <p><strong>Email:</strong> {{ $student->email }}</p>
                                                <p><strong>Address:</strong> {{ $student->address }}</p>
                                                @if ($student->image)
                                                    <p><strong>Image:</strong><br>
                                                        <img src="{{ asset('storage/' . $student->image) }}"
                                                            class="img-thumbnail" style="height: 100px;">
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editStudentModal{{ $student->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <form action="{{ route('students.update', $student->id) }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Student</h5>
                                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Name</label>
                                                        <input type="text" class="form-control" name="name"
                                                            value="{{ $student->name }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Guardian</label>
                                                        <input type="text" class="form-control" name="guardian"
                                                            value="{{ $student->guardian }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Class</label>
                                                        <select class="form-control" name="class_id" required>
                                                            @foreach ($classes as $class)
                                                                <option value="{{ $class->id }}"
                                                                    {{ $student->class_id == $class->id ? 'selected' : '' }}>
                                                                    {{ $class->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Section</label>
                                                        <select class="form-control" name="section_id" required>
                                                            @foreach ($sections as $section)
                                                                <option value="{{ $section->id }}"
                                                                    {{ $student->section_id == $section->id ? 'selected' : '' }}>
                                                                    {{ $section->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Roll No</label>
                                                        <input type="number" class="form-control" name="roll_no"
                                                            value="{{ $student->roll_no }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Birthday</label>
                                                        <input type="date" class="form-control" name="birthday"
                                                            value="{{ \Carbon\Carbon::parse($student->birthday)->format('Y-m-d') }}"
                                                            required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Gender</label>
                                                        <select name="gender" class="form-control" required>
                                                            <option value="Male"
                                                                {{ $student->gender == 'Male' ? 'selected' : '' }}>Male
                                                            </option>
                                                            <option value="Female"
                                                                {{ $student->gender == 'Female' ? 'selected' : '' }}>Female
                                                            </option>
                                                            <option value="Other"
                                                                {{ $student->gender == 'Other' ? 'selected' : '' }}>Other
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Phone</label>
                                                        <input type="text" class="form-control" name="phone_number"
                                                            value="{{ $student->phone_number }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email"
                                                            value="{{ $student->email }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Address</label>
                                                        <textarea class="form-control" name="address">{{ $student->address }}</textarea>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Image</label>
                                                        <input type="file" class="form-control" name="image">
                                                        @if ($student->image)
                                                            <img src="{{ asset('storage/' . $student->image) }}"
                                                                class="img-thumbnail mt-2" style="height: 100px;">
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Update Student</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Modal -->
                                <div class="modal fade" id="deleteStudentModal{{ $student->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('students.destroy', $student->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Delete Student</h5>
                                                    <button class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Are you sure you want to delete this student?
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <span>Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }}
                        entries</span>
                    {{ $students->links() }}
                </div>
            </div>
        </div>


        <!-- Add Student Modal -->
        <div class="modal fade top-modal" id="addStudentModal" tabindex="-1" aria-labelledby="addStudentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="addStudentModalLabel">Admit New Student</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Guardian</label>
                                <input type="text" class="form-control" name="guardian" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Class</label>
                                <select class="form-control" name="class_id" required>
                                    <option value="" disabled selected>Select Class</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Section</label>
                                <select class="form-control" name="section_id" required>
                                    <option value="" disabled selected>Select Section</option>
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Roll No</label>
                                <input type="number" class="form-control" name="roll_no" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Birthday</label>
                                <input type="date" class="form-control" name="birthday" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-control" required>
                                    <option value="" disabled selected>Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" class="form-control" name="phone_number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" name="image"
                                    onchange="previewStudentImage(event)">
                                <img id="previewImage" src="{{ asset('images/default-avatar.png') }}"
                                    class="img-thumbnail mt-2" style="height: 100px;">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Admit Student</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview Image Script -->
        <script>
            function previewStudentImage(event) {
                const reader = new FileReader();
                reader.onload = function() {
                    const output = document.getElementById('previewImage');
                    output.src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>


    </div>
@endsection
