@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Display error message if no class is assigned -->
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admitstudents.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Classes</span></li>
                </ul>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                @if($class)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">Class Name</th>
                                <th class="h6 text-gray-300">Numeric Name</th>
                                <th class="h6 text-gray-300">Teacher</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->numeric_name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $class->teacher->name }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-warning">
                        No class assigned to this student.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
