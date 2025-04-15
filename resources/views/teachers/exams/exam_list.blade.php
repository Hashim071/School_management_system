@extends('layouts.teacher_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('teachers.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Exam List</span></li>
                </ul>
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
                            <th class="h6 text-gray-300">Academic Year</th>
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

                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $exams->links() }}
            </div>
        </div>

    </div>
@endsection
