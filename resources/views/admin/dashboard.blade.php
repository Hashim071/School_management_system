@extends('layouts.admin_layout')
@section('content')
    <div class="dashboard-body">

        <div class="row gy-4">
            <div class="col-lg-9">
                <!-- Widgets Start -->
                <div class="row gy-4">

                    {{-- Total Staff --}}
                    <div class="col-xxl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $totalStaff }}</h4>
                                <span class="text-gray-600">Total Staff</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-main-600 text-white text-2xl">
                                        <i class="ph-fill ph-briefcase"></i>
                                    </span>
                                    <div id="complete-course" class="remove-tooltip-title rounded-tooltip-value"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Total Students --}}
                    <div class="col-xxl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $totalStudents }}</h4>
                                <span class="text-gray-600">Total Students</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-main-two-600 text-white text-2xl">
                                        <i class="ph-fill ph-users"></i>
                                    </span>
                                    <div id="earned-certificate" class="remove-tooltip-title rounded-tooltip-value">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- Total Teachers --}}
                    <div class="col-xxl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $totalTeachers }}</h4>
                                <span class="text-gray-600">Total Teachers</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-purple-600 text-white text-2xl">
                                        <i class="ph-fill ph-graduation-cap"></i>
                                    </span>
                                    <div id="course-progress" class="remove-tooltip-title rounded-tooltip-value">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    {{-- Total Fees Collected --}}
                    <div class="col-xxl-3 col-sm-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ number_format($totalFeesCollected, 2) }}</h4> {{-- format as needed --}}
                                <span class="text-gray-600">Total Fees Collected</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-warning-600 text-white text-2xl">
                                        <i class="ph-fill ph-currency-dollar"></i>
                                    </span>
                                    <div id="community-support" class="remove-tooltip-title rounded-tooltip-value">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Widgets End -->

                <!-- Top Course Start -->
                <div class="card mt-24">
                    <div class="card-body">
                        <div class="mb-20 flex-between flex-wrap gap-8">
                            <h4 class="mb-0">Study Statistics</h4>
                            <div class="flex-align gap-16 flex-wrap">
                                <div class="flex-align flex-wrap gap-16">
                                    <div class="flex-align flex-wrap gap-8">
                                        <span class="w-8 h-8 rounded-circle bg-main-600"></span>
                                        <span class="text-13 text-gray-600">Study</span>
                                    </div>
                                    <div class="flex-align flex-wrap gap-8">
                                        <span class="w-8 h-8 rounded-circle bg-main-two-600"></span>
                                        <span class="text-13 text-gray-600">Test</span>
                                    </div>
                                </div>
                                <select class="form-select form-control text-13 px-8 pe-24 py-8 rounded-8 w-auto">
                                    <option value="1">Yearly</option>
                                    <option value="1">Monthly</option>
                                    <option value="1">Weekly</option>
                                    <option value="1">Today</option>
                                </select>
                            </div>
                        </div>

                        <div id="doubleLineChart" class="tooltip-style y-value-left"></div>

                    </div>
                </div>
                <!-- Top Course End -->

            </div>

            <div class="col-lg-3">
                <!-- Calendar Start -->
                <div class="card">
                    <div class="card-body">
                        <div class="calendar">
                            <div class="calendar__header">
                                <button type="button" class="calendar__arrow left"><i
                                        class="ph ph-caret-left"></i></button>
                                <p class="display h6 mb-0">""</p>
                                <button type="button" class="calendar__arrow right"><i
                                        class="ph ph-caret-right"></i></button>
                            </div>

                            <div class="calendar__week week">
                                <div class="calendar__week-text">Su</div>
                                <div class="calendar__week-text">Mo</div>
                                <div class="calendar__week-text">Tu</div>
                                <div class="calendar__week-text">We</div>
                                <div class="calendar__week-text">Th</div>
                                <div class="calendar__week-text">Fr</div>
                                <div class="calendar__week-text">Sa</div>
                            </div>
                            <div class="days"></div>
                        </div>
                    </div>
                </div>
                <!-- Calendar End -->

                <!-- Assignment Start -->
                <div class="card mt-24">
                    <div class="card-body">
                        <div class="mb-20 flex-between flex-wrap gap-8">
                            <h4 class="mb-0">Quick Links</h4>
                        </div>

                        <!-- Add Assignment -->
                        <div
                            class="p-xl-4 py-16 px-12 flex-between gap-8 rounded-8 border border-gray-100 hover-border-gray-200 transition-1 mb-16">
                            <div class="flex-align flex-wrap gap-8">
                                <span
                                    class="text-main-600 bg-main-50 w-44 h-44 rounded-circle flex-center text-2xl flex-shrink-0">
                                    <i class="ph-fill ph-clipboard-text"></i> <!-- better for assignments -->
                                </span>
                                <div>
                                    <h6 class="mb-0">Add Assignments</h6>
                                    <span class="text-13 text-gray-400">Due in 9 days</span>
                                </div>
                            </div>
                            <a href="{{ route('assignments.index') }}" class="text-gray-900 hover-text-main-600">
                                <i class="ph ph-caret-right"></i>
                            </a>
                        </div>

                        <!-- Add Class -->
                        <div
                            class="p-xl-4 py-16 px-12 flex-between gap-8 rounded-8 border border-gray-100 hover-border-gray-200 transition-1 mb-16">
                            <div class="flex-align flex-wrap gap-8">
                                <span
                                    class="text-main-600 bg-main-50 w-44 h-44 rounded-circle flex-center text-2xl flex-shrink-0">
                                    <i class="ph-fill ph-chalkboard-teacher"></i> <!-- appropriate for class -->
                                </span>
                                <div>
                                    <h6 class="mb-0">Add Class</h6>
                                    <span class="text-13 text-gray-400">Due in 2 days</span>
                                </div>
                            </div>
                            <a href="{{ route('classes.index') }}" class="text-gray-900 hover-text-main-600">
                                <i class="ph ph-caret-right"></i>
                            </a>
                        </div>

                        <!-- Add New Student -->
                        <div
                            class="p-xl-4 py-16 px-12 flex-between gap-8 rounded-8 border border-gray-100 hover-border-gray-200 transition-1">
                            <div class="flex-align flex-wrap gap-8">
                                <span
                                    class="text-main-600 bg-main-50 w-44 h-44 rounded-circle flex-center text-2xl flex-shrink-0">
                                    <i class="ph-fill ph-user-plus"></i> <!-- for adding new student -->
                                </span>
                                <div>
                                    <h6 class="mb-0">Add New Student</h6>
                                    <span class="text-13 text-gray-400">Due in 5 days</span>
                                </div>
                            </div>
                            <a href="{{ route('students.index') }}" class="text-gray-900 hover-text-main-600">
                                <i class="ph ph-caret-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Assignment End -->

            </div>

        </div>
    </div>

    {{-- </div> --}}
@endsection
