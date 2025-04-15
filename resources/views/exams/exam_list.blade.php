@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Exam List</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addExamModal">
                    Add New Exam
                </button>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Exam Name</th>
                            <th class="h6 text-gray-300">Date</th>
                            <th class="h6 text-gray-300">Academic Year</th> <!-- Added Academic Year column -->
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($exams as $exam)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $exam->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $exam->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $exam->exam_date }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $exam->academicSession->session_name }}</span>
                                </td> <!-- Display Academic Year -->
                                <td>
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editExamModal{{ $exam->id }}">
                                        Edit
                                    </button>
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteExamModal{{ $exam->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Exam Modal -->
                            @foreach ($exams as $exam)
                                <div class="modal fade" id="editExamModal{{ $exam->id }}" tabindex="-1"
                                    aria-labelledby="editExamModalLabel{{ $exam->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Exam</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('exams.update', $exam->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="examName" class="form-label">Exam Name</label>
                                                        <input type="text" class="form-control" id="examName"
                                                            name="name" value="{{ $exam->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="exam_date" class="form-label">Exam Date</label>
                                                        <input type="date" class="form-control" id="exam_date"
                                                            name="exam_date" value="{{ $exam->exam_date }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="academic_year" class="form-label">Academic Year</label>
                                                        <select name="academic_year" class="form-control" required>
                                                            @foreach ($academicYears as $academicYear)
                                                                <option value="{{ $academicYear->id }}"
                                                                    {{ $academicYear->id == $exam->academic_session_id ? 'selected' : '' }}>
                                                                    {{ $academicYear->session_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-main">Update Exam</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <!-- Delete Exam Modal -->
                            @foreach ($exams as $exam)
                                <div class="modal fade" id="deleteExamModal{{ $exam->id }}" tabindex="-1"
                                    aria-labelledby="deleteExamModalLabel{{ $exam->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Exam</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('exams.destroy', $exam->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete
                                                        <strong>{{ $exam->name }}</strong>?</p>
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
            <div class="card-footer">
                {{ $exams->links() }}
            </div>
        </div>

        <!-- Add Exam Modal -->
        <div class="modal fade" id="addExamModal" tabindex="-1" aria-labelledby="addExamModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addExamModalLabel">Add New Exam</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('exams.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Exam Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="exam_date" class="form-label">Exam Date</label>
                                <input type="date" class="form-control" id="exam_date" name="exam_date" required>
                            </div>
                            <div class="mb-3">
                                <label for="academic_year" class="form-label">Academic Year</label>
                                <select name="academic_year" class="form-control" required>
                                    @foreach ($academicYears as $academicYear)
                                        <option value="{{ $academicYear->id }}">{{ $academicYear->session_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Exam</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>




    </div>
@endsection
