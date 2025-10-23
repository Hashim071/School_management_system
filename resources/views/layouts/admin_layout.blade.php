<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title -->
    <title>Student Management System</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/thumbs/Logo.jpg') }}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- file upload -->
    <link rel="stylesheet" href="{{ asset('assets/css/file-upload.css') }}">
    <!-- plyr -->
    <link rel="stylesheet" href="{{ asset('assets/css/plyr.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css">
    <!-- full calendar -->
    <link rel="stylesheet" href="{{ asset('assets/css/full-calendar.css') }}">
    <!-- jquery Ui -->
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
    <!-- editor quill Ui -->
    <link rel="stylesheet" href="{{ asset('assets/css/editor-quill.css') }}">
    <!-- apex charts Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/apexcharts.css') }}">
    <!-- calendar Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/calendar.css') }}">
    <!-- jvector map Css -->
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-jvectormap-2.0.5.css') }}">
    <!-- Main css -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- Add this to your <head> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



</head>

<body>

    <!--==================== Preloader Start ====================-->
    <div class="preloader">
        <div class="loader"></div>
    </div>
    <!--==================== Preloader End ====================-->

    <!--==================== Sidebar Overlay End ====================-->
    <div class="side-overlay"></div>
    <!--==================== Sidebar Overlay End ====================-->

    <!-- ============================ Sidebar Start ============================ -->
    <div class="dashboard-main-wrapper">
        <aside class="sidebar">
            <!-- sidebar close btn -->
            <button type="button"
                class="sidebar-close-btn text-gray-500 hover-text-white hover-bg-main-600 text-md w-24 h-24 border border-gray-100 hover-border-main-600 d-xl-none d-flex flex-center rounded-circle position-absolute"><i
                    class="ph ph-x"></i></button>
            <!-- sidebar close btn -->

            <a href="{{ route('admin.dashboard') }}"
                class="sidebar__logo text-center p-20 position-sticky inset-block-start-0 bg-white w-100 z-1 pb-10">
                <img src="{{ asset('assets/images/thumbs/Logo.jpg') }}" alt="Logo">

            </a>

            {{-- Side Bar --}}
            <div class="sidebar-menu-wrapper overflow-y-auto scroll-sm">
                <div class="p-20 pt-10">
                    <ul class="sidebar-menu">

                        {{-- Dashboard --}}
                        <li class="sidebar-menu__item">
                            <a href="{{ route('admin.dashboard') }}" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-squares-four"></i></span>
                                <span class="text">Admin Dashboard</span>
                            </a>
                        </li>


                        {{-- All Classes --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-users"></i></span>
                                <span class="text">Class</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- All Classes --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('classes.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard"></i></span> All Classes
                                    </a>
                                </li>
                                {{-- All Sections --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('sections.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-grid"></i></span> All Sections
                                    </a>
                                </li>
                                {{-- Teacher Schedules --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('schedules.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calendar"></i></span> Teacher Schedules
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{route('student_schedule.index')}}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calendar"></i></span> Student Schedules
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{route('assignments.index')}}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calendar"></i></span> Assignments
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{route('submission.index')}}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calendar"></i></span> Submission
                                    </a>
                                </li>
                            </ul>
                        </li>


                        {{-- Subjects --}}
                        <li class="sidebar-menu__item">
                            <a href="{{ route('subjects.index') }}" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-book"></i></span>
                                <span class="text">Subjects</span>
                            </a>
                        </li>


                        {{-- Students List --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-users"></i></span>
                                <span class="text">Students</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- Admit Student --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('students.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-user-plus"></i></span> Admit Student
                                    </a>
                                </li>
                                {{-- Academic Session --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('academic_sessions.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calendar-check"></i></span> Academic
                                        Session
                                    </a>
                                </li>
                            </ul>
                        </li>


                        {{-- Staff --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-users-three"></i></span> <!-- Updated Icon -->
                                <span class="text">Staff</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- Staff List --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('staff.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-list"></i></span> Staff List
                                    </a>
                                </li>
                                {{-- Accountants --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('accountants.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calculator"></i></span> Accountants
                                    </a>
                                </li>
                                {{-- Teachers --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('teachers.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard-teacher"></i></span> Teacher
                                    </a>
                                </li>
                            </ul>
                        </li>


                        {{-- Daily Attendance --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-calendar-check"></i></span> <!-- Updated Icon -->
                                <span class="text">Daily Attendance</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- Student Attendance --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('student_attendance.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-clipboard"></i></span> Student Attendance
                                    </a>
                                </li>
                                {{-- Teacher Attendance --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('staff_attendance.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard-teacher"></i></span> Staff
                                        Attendance
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Manage Leave --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-calendar-check"></i></span> <!-- Updated Icon -->
                                <span class="text">Manage Leave</span>
                            </a>
                            <ul class="sidebar-submenu">
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('leave-type.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-clipboard"></i></span> Leave Type
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('student_leave.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard-teacher"></i></span> Student
                                        Leave
                                        Application
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('teacher-leave.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard-teacher"></i></span> Teacher
                                        Leave
                                        Application
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{route('student-leave.approved')}}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard-teacher"></i></span> Approved
                                        Application
                                    </a>
                                </li>

                                <li class="sidebar-submenu__item">
                                    <a href="{{route('student-leave.declined')}}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-chalkboard-teacher"></i></span> Declined
                                        Application
                                    </a>
                                </li>
                            </ul>
                        </li>


                        {{-- Exams --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-graduation-cap"></i></span> <!-- Exam Icon -->
                                <span class="text">Exams</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- Exam List --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('exams.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-list"></i></span> Exam List
                                    </a>
                                </li>
                                {{-- Exam Schedule --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('exam.schedule.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-calendar-check"></i></span> Exam Schedule
                                    </a>
                                </li>
                                {{-- Marks Entry --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('marks_entry.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-pencil-simple"></i></span> Marks Entry
                                    </a>
                                </li>
                                {{-- Marks Sheet --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('marksheet.form') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-file-text"></i></span> Marks Sheet
                                    </a>
                                </li>
                            </ul>
                        </li>


                        {{-- Generate Cards --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-credit-card"></i></span>
                                <!-- Generate Card Icon -->
                                <span class="text">Generate Card</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- Student ID Card --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('student_cards.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-cardholder"></i></span> Student ID Card
                                    </a>
                                </li>
                                {{-- Staff ID Card --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('staff_cards.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-badge"></i></span> Staff ID Card
                                    </a>
                                </li>
                                {{-- Student Admit Card --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('admit_cards.generate_form') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-file-earmark"></i></span> Student Admit
                                        Card
                                    </a>
                                </li>
                            </ul>
                        </li>

                        {{-- Accounts --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-wallet"></i></span> <!-- Accounts Icon -->
                                <span class="text">Accounts</span>
                            </a>
                            <ul class="sidebar-submenu">
                                {{-- Fee Collections --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('fee_collection.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-money"></i></span> Fee Collections
                                    </a>
                                </li>

                                {{-- Fee Type --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('fee_types.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-tags"></i></span> Fee Type
                                    </a>
                                </li>

                                {{-- Discounts --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('discounts.index') }}" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-percent"></i></span> Discounts
                                    </a>
                                </li>
                            </ul>
                        </li>


                        {{-- Payroll --}}
                        <li class="sidebar-menu__item has-dropdown">
                            <a href="javascript:void(0)" class="sidebar-menu__link">
                                <span class="icon"><i class="ph ph-briefcase"></i></span>
                                <!-- Alternative Payroll Icon -->
                                <span class="text">Payroll</span>
                            </a>

                            <ul class="sidebar-submenu">
                                {{-- Salary Grade --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('payroll.salary_grade.index') }}"
                                        class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-clipboard"></i></span> Salary Grade
                                    </a>
                                </li>
                                {{-- Salary Payment --}}
                                <li class="sidebar-submenu__item">
                                    <a href="{{ route('payroll.salary_payment.index') }}"
                                        class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-credit-card"></i></span> Salary Payment
                                    </a>
                                </li>
                                {{-- Salary History --}}
                                <li class="sidebar-submenu__item">
                                    <a href="" class="sidebar-submenu__link">
                                        <span class="icon"><i class="ph ph-history"></i></span> Salary History
                                    </a>
                                </li>
                            </ul>
                        </li>


                    </ul>
                </div>

            </div>

        </aside>

        <!-- ============================ Sidebar End  ============================ -->

        <div class="top-navbar flex-between gap-16">
            <div class="flex-align gap-16">
                <!-- Toggle Button Start -->
                <button type="button" class="toggle-btn d-xl-none d-flex text-26 text-gray-500">
                    <i class="ph ph-list"></i>
                </button>
                <!-- Toggle Button End -->
            </div>

            <div class="flex-align gap-16">
                <div class="flex-align gap-8">
                    <!-- Notification Start -->
                    <div class="dropdown">
                        <button
                            class="dropdown-btn shaking-animation text-gray-500 w-40 h-40 bg-main-50 hover-bg-main-100 transition-2 rounded-circle text-xl flex-center"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="position-relative">
                                <i class="ph ph-bell"></i>
                                <span class="alarm-notify position-absolute end-0"></span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu--lg border-0 bg-transparent p-0">
                            <div class="card border border-gray-100 rounded-12 box-shadow-custom p-0 overflow-hidden">
                                <div class="card-body p-0">
                                    <div class="py-8 px-24 bg-main-600">
                                        <div class="flex-between">
                                            <h5 class="text-xl fw-semibold text-white mb-0">Notifications</h5>
                                            <div class="flex-align gap-12">
                                                <button type="button"
                                                    class="bg-white rounded-6 text-sm px-8 py-2 hover-text-primary-600">
                                                    New
                                                </button>
                                                <button type="button"
                                                    class="close-dropdown hover-scale-1 text-xl text-white">
                                                    <i class="ph ph-x"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#"
                                        class="py-13 px-24 fw-bold text-center d-block text-primary-600 border-top border-gray-100 hover-text-decoration-underline">
                                        View All
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Notification End -->
                </div>

                <!-- User Profile Start -->
                <div class="dropdown">
                    <button
                        class="users arrow-down-icon border border-gray-200 rounded-pill p-4 d-inline-block pe-40 position-relative"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="position-relative">
                            <img src="{{ asset('assets/images/thumbs/user-img.png') }}" alt="Image"
                                class="h-32 w-32 rounded-circle">
                            <span
                                class="activation-badge w-8 h-8 position-absolute inset-block-end-0 inset-inline-end-0"></span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu--lg border-0 bg-transparent p-0">
                        <div class="card border border-gray-100 rounded-12 box-shadow-custom">
                            <div class="card-body">
                                <div class="flex-align gap-8 mb-20 pb-20 border-bottom border-gray-100">
                                    @if (Auth::check())
                                        <!-- Check if the user is logged in -->
                                        <img src="{{ asset('assets/images/thumbs/user-img.png') }}" alt=""
                                            class="w-54 h-54 rounded-circle">
                                        <div>
                                            <h4 class="mb-0">{{ Auth::user()->name }}</h4>
                                            <p class="fw-medium text-13 text-gray-200">{{ Auth::user()->email }}</p>
                                        </div>
                                    @else
                                        <p class="text-gray-300">No user is logged in.</p>
                                        <!-- Display a message if no user is logged in -->
                                    @endif
                                </div>
                                <ul class="max-h-270 overflow-y-auto scroll-sm pe-4">
                                    <li class="pt-8 border-top border-gray-100">
                                        <a href="{{ route('logout') }}"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                            class="py-12 text-15 px-20 hover-bg-danger-50 text-gray-300 hover-text-danger-600 rounded-8 flex-align gap-8 fw-medium text-15">
                                            <span class="text-2xl text-danger-600 d-flex"><i
                                                    class="ph ph-sign-out"></i></span>
                                            <span class="text">Log Out</span>
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- User Profile End -->
            </div>
        </div>


        @yield('content')

        {{-- Footer --}}
        <div class="dashboard-footer">
            <div class="flex-between flex-wrap gap-16">
                <p class="text-gray-300 text-13 fw-normal"> &copy; Copyright Edmate 2024, All Right Reserverd</p>
                <div class="flex-align flex-wrap gap-16">
                    <a href="#"
                        class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">License</a>
                    <a href="#"
                        class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">More
                        Themes</a>
                    <a href="#"
                        class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">Documentation</a>
                    <a href="#"
                        class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">Support</a>
                </div>
            </div>
        </div>

    </div>
    @stack('scripts')

    <!-- Jquery js -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{ asset('assets/js/boostrap.bundle.min.js') }}"></script>
    <!-- Phosphor Js -->
    <script src="{{ asset('assets/js/phosphor-icon.js') }}"></script>
    <!-- file upload -->
    <script src="{{ asset('assets/js/file-upload.js') }}"></script>
    <!-- plyr -->
    <script src="{{ asset('assets/js/plyr.js') }}"></script>
    <!-- dataTables -->
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
    <!-- full calendar -->
    <script src="{{ asset('assets/js/full-calendar.js') }}"></script>
    <!-- jQuery UI -->
    <script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
    <!-- Editor Quill -->
    <script src="{{ asset('assets/js/editor-quill.js') }}"></script>
    <!-- apex charts -->
    <script src="{{ asset('assets/js/apexcharts.min.js') }}"></script>
    <!-- Calendar Js -->
    <script src="{{ asset('assets/js/calendar.js') }}"></script>
    <!-- jvectormap Js -->
    <script src="{{ asset('assets/js/jquery-jvectormap-2.0.5.min.js') }}"></script>
    <!-- jvectormap world Js -->
    <script src="{{ asset('assets/js/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <!-- main js -->
    <script src="{{ asset('assets/js/main.js') }}"></script>



    <script>
        function createChart(chartId, chartColor) {

            let currentYear = new Date().getFullYear();

            var options = {
                series: [{
                    name: 'series1',
                    data: [18, 25, 22, 40, 34, 55, 50, 60, 55, 65],
                }, ],
                chart: {
                    type: 'area',
                    width: 80,
                    height: 42,
                    sparkline: {
                        enabled: true // Remove whitespace
                    },

                    toolbar: {
                        show: false
                    },
                    padding: {
                        left: 0,
                        right: 0,
                        top: 0,
                        bottom: 0
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 1,
                    colors: [chartColor],
                    lineCap: 'round'
                },
                grid: {
                    show: true,
                    borderColor: 'transparent',
                    strokeDashArray: 0,
                    position: 'back',
                    xaxis: {
                        lines: {
                            show: false
                        }
                    },
                    yaxis: {
                        lines: {
                            show: false
                        }
                    },
                    row: {
                        colors: undefined,
                        opacity: 0.5
                    },
                    column: {
                        colors: undefined,
                        opacity: 0.5
                    },
                    padding: {
                        top: 0,
                        right: 0,
                        bottom: 0,
                        left: 0
                    },
                },
                fill: {
                    type: 'gradient',
                    colors: [chartColor], // Set the starting color (top color) here
                    gradient: {
                        shade: 'light', // Gradient shading type
                        type: 'vertical', // Gradient direction (vertical)
                        shadeIntensity: 0.5, // Intensity of the gradient shading
                        gradientToColors: [`${chartColor}00`], // Bottom gradient color (with transparency)
                        inverseColors: false, // Do not invert colors
                        opacityFrom: .5, // Starting opacity
                        opacityTo: 0.3, // Ending opacity
                        stops: [0, 100],
                    },
                },
                // Customize the circle marker color on hover
                markers: {
                    colors: [chartColor],
                    strokeWidth: 2,
                    size: 0,
                    hover: {
                        size: 8
                    }
                },
                xaxis: {
                    labels: {
                        show: false
                    },
                    categories: [`Jan ${currentYear}`, `Feb ${currentYear}`, `Mar ${currentYear}`, `Apr ${currentYear}`,
                        `May ${currentYear}`, `Jun ${currentYear}`, `Jul ${currentYear}`, `Aug ${currentYear}`,
                        `Sep ${currentYear}`, `Oct ${currentYear}`, `Nov ${currentYear}`, `Dec ${currentYear}`
                    ],
                    tooltip: {
                        enabled: false,
                    },
                },
                yaxis: {
                    labels: {
                        show: false
                    }
                },
                tooltip: {
                    x: {
                        format: 'dd/MM/yy HH:mm'
                    },
                },
            };

            var chart = new ApexCharts(document.querySelector(`#${chartId}`), options);
            chart.render();
        }

        // Call the function for each chart with the desired ID and color
        createChart('complete-course', '#2FB2AB');
        createChart('earned-certificate', '#27CFA7');
        createChart('course-progress', '#6142FF');
        createChart('community-support', '#FA902F');


        // =========================== Double Line Chart Start ===============================
        function createLineChart(chartId, chartColor) {
            var options = {
                series: [{
                        name: 'Study',
                        data: [8, 15, 9, 20, 10, 33, 13, 22, 8, 17, 10, 15],
                    },
                    {
                        name: 'Test',
                        data: [8, 24, 18, 40, 18, 48, 22, 38, 18, 30, 20, 28],
                    },
                ],
                chart: {
                    type: 'area',
                    width: '100%',
                    height: 300,
                    sparkline: {
                        enabled: false // Remove whitespace
                    },
                    toolbar: {
                        show: false
                    },
                    padding: {
                        left: 0,
                        right: 0,
                        top: 0,
                        bottom: 0
                    }
                },
                colors: ['#3D7FF9', chartColor], // Set the color of the series
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: 'smooth',
                    width: 1,
                    colors: ["#3D7FF9", chartColor],
                    lineCap: 'round',
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.9, // Decrease this value to reduce opacity
                        opacityTo: 0.2, // Decrease this value to reduce opacity
                        stops: [0, 100]
                    }
                },
                grid: {
                    show: true,
                    borderColor: '#E6E6E6',
                    strokeDashArray: 3,
                    position: 'back',
                    xaxis: {
                        lines: {
                            show: false
                        }
                    },
                    yaxis: {
                        lines: {
                            show: true
                        }
                    },
                    row: {
                        colors: undefined,
                        opacity: 0.5
                    },
                    column: {
                        colors: undefined,
                        opacity: 0.5
                    },
                    padding: {
                        top: 0,
                        right: 0,
                        bottom: 0,
                        left: 0
                    },
                },
                // Customize the circle marker color on hover
                markers: {
                    colors: ["#3D7FF9", chartColor],
                    strokeWidth: 3,
                    size: 0,
                    hover: {
                        size: 8
                    }
                },
                xaxis: {
                    labels: {
                        show: false
                    },
                    categories: [`Jan`, `Feb`, `Mar`, `Apr`, `May`, `Jun`, `Jul`, `Aug`, `Sep`, `Oct`, `Nov`, `Dec`],
                    tooltip: {
                        enabled: false,
                    },
                    labels: {
                        formatter: function(value) {
                            return value;
                        },
                        style: {
                            fontSize: "14px"
                        }
                    },
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return "$" + value + "Hr";
                        },
                        style: {
                            fontSize: "14px"
                        }
                    },
                },
                tooltip: {
                    x: {
                        format: 'dd/MM/yy HH:mm'
                    },
                },
                legend: {
                    show: false,
                    position: 'top',
                    horizontalAlign: 'right',
                    offsetX: -10,
                    offsetY: -0
                }
            };

            var chart = new ApexCharts(document.querySelector(`#${chartId}`), options);
            chart.render();
        }
        createLineChart('doubleLineChart', '#27CFA7');
        // =========================== Double Line Chart End ===============================

        // ================================= Multiple Radial Bar Chart Start =============================
        var options = {
            series: [100, 60, 25],
            chart: {
                height: 172,
                type: 'radialBar',
            },
            colors: ['#3D7FF9', '#27CFA7', '#020203'],
            stroke: {
                lineCap: 'round',
            },
            plotOptions: {
                radialBar: {
                    hollow: {
                        size: '30%', // Adjust this value to control the bar width
                    },
                    dataLabels: {
                        name: {
                            fontSize: '16px',
                        },
                        value: {
                            fontSize: '16px',
                        },
                        total: {
                            show: true,
                            formatter: function(w) {
                                return '82%'
                            }
                        }
                    }
                }
            },
            labels: ['Completed', 'In Progress', 'Not Started'],
        };

        var chart = new ApexCharts(document.querySelector("#radialMultipleBar"), options);
        chart.render();
        // ================================= Multiple Radial Bar Chart End =============================

        // ========================== Export Js Start ==============================
        document.getElementById('exportOptions').addEventListener('change', function() {
            const format = this.value;
            const table = document.getElementById('studentTable');
            let data = [];
            const headers = [];

            // Get the table headers
            table.querySelectorAll('thead th').forEach(th => {
                headers.push(th.innerText.trim());
            });

            // Get the table rows
            table.querySelectorAll('tbody tr').forEach(tr => {
                const row = {};
                tr.querySelectorAll('td').forEach((td, index) => {
                    row[headers[index]] = td.innerText.trim();
                });
                data.push(row);
            });

            if (format === 'csv') {
                downloadCSV(data);
            } else if (format === 'json') {
                downloadJSON(data);
            }
        });

        function downloadCSV(data) {
            const csv = data.map(row => Object.values(row).join(',')).join('\n');
            const blob = new Blob([csv], {
                type: 'text/csv'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'students.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        function downloadJSON(data) {
            const json = JSON.stringify(data, null, 2);
            const blob = new Blob([json], {
                type: 'application/json'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'students.json';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
        // ========================== Export Js End ==============================
    </script>


</body>

</html>
