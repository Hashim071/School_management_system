@extends('layouts.accountant_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('accountants.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Academic Sessions</span></li>
                </ul>
            </div>

        </div>

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table id="sessionTable" class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Session Name</th>
                            <th class="h6 text-gray-300">Start Date</th>
                            <th class="h6 text-gray-300">End Date</th>
                            {{-- <th class="h6 text-gray-300">Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($academicSessions as $session)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $session->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $session->session_name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $session->start_date }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $session->end_date }}</span></td>

                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
