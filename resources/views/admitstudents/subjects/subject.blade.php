@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admitstudents.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">My Subjects</span></li>
                </ul>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Subject Name</th>
                            <th class="h6 text-gray-300">Class</th>
                            <th class="h6 text-gray-300">Teacher</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $subject)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $subject->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $subject->name }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $subject->manageClass->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @if ($subject->teacher && $subject->teacher->staff)
                                        <span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $subject->teacher->staff->name }}</span>
                                    @else
                                        <span class="h6 mb-0 fw-medium text-gray-300">No teacher assigned</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-gray-400">No subjects found for your class.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
