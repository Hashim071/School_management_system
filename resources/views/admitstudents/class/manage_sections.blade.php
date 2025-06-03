@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admitstudents.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Sections</span></li>
                </ul>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                @if ($section)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Section Name</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Teacher</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $section->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $section->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $section->manageClass->name }}
                                    </span></td>
                                <td>
                                    @if ($section->teacher)
                                        <span class="h6 mb-0 fw-medium text-gray-300">{{ $section->teacher->name }}</span>
                                    @else
                                        <span class="h6 mb-0 fw-medium text-gray-300">No Teacher Assigned</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-warning">
                        No section assigned to this student.
                    </div>
                @endif
            </div>
            <!-- Removed pagination since we're only displaying one section -->
        </div>

    </div>
@endsection
