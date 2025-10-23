@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Classes</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <div class="position-relative text-gray-500 flex-align gap-4 text-13">
                    <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                        data-bs-toggle="modal" data-bs-target="#addClassModal">
                        Add New Class
                    </button>
                </div>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Class Name</th>
                            <th class="h6 text-gray-300">Numeric Name</th>
                            <th class="h6 text-gray-300">Teacher</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($classes as $class)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->numeric_name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->teacher->staff->name }}</span></td>

                                <td>
                                    <!-- Edit Button - Opens Edit Modal -->
                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editClassModal{{ $class->id }}">
                                        Edit
                                    </button>

                                    <!-- Delete Button - Opens Delete Modal -->
                                    <button type="button"
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteClassModal{{ $class->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $classes->links() }}
            </div>
        </div>

        <!-- Edit Class Modal -->
        @foreach ($classes as $class)
            <div class="modal fade" id="editClassModal{{ $class->id }}" tabindex="-1"
                aria-labelledby="editClassModalLabel{{ $class->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editClassModalLabel{{ $class->id }}">Edit Class</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('classes.update', $class->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="name{{ $class->id }}" class="form-label">Class Name</label>
                                    <input type="text" class="form-control" id="name{{ $class->id }}" name="name"
                                        value="{{ $class->name }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="numeric_name{{ $class->id }}" class="form-label">Numeric Name</label>
                                    <input type="number" class="form-control" id="numeric_name{{ $class->id }}"
                                        name="numeric_name" value="{{ $class->numeric_name }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="teacher_id{{ $class->id }}" class="form-label">Teacher</label>
                                    <select class="form-select" id="teacher_id{{ $class->id }}" name="teacher_id"
                                        required>
                                        <option value="" disabled>Select Teacher</option>
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->id }}"
                                                {{ $class->teacher_id == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->staff->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-main">Update Class</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Delete Class Modal -->
        @foreach ($classes as $class)
            <div class="modal fade" id="deleteClassModal{{ $class->id }}" tabindex="-1"
                aria-labelledby="deleteClassModalLabel{{ $class->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteClassModalLabel{{ $class->id }}">Delete Class</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('classes.destroy', $class->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-body">
                                <p>Are you sure you want to delete the class <strong>{{ $class->name }}</strong>?</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach


        <!-- Add Class Modal -->
        <div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addClassModalLabel">Add New Class</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('classes.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Class Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="numeric_name" class="form-label">Numeric Name</label>
                                <input type="number" class="form-control" id="numeric_name" name="numeric_name"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="teacher_id" class="form-label">Teacher</label>
                                <select class="form-select" id="teacher_id" name="teacher_id" required>
                                    <option value="" selected disabled>Select Teacher</option>
                                    @foreach ($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->staff->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Class</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
