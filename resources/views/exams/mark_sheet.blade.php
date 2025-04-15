@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">

        <!-- Breadcrumb -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Marks Sheet</span></li>
            </ul>
        </div>

        <!-- Marksheet Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('marksheet.generate') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="text-gray-600 text-13">Academic Year:</label>
                            <select name="academic_session_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select</option>
                                @foreach ($sessions as $session)
                                    <option value="{{ $session->id }}">{{ $session->session_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="text-gray-600 text-13">Exam:</label>
                            <select name="exam_id" class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select</option>
                                @foreach ($exams as $exam)
                                    <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="text-gray-600 text-13">Class:</label>
                            <select name="class_id" id="class-dropdown"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="text-gray-600 text-13">Section:</label>
                            <select name="section_id" id="section-dropdown"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label class="text-gray-600 text-13">Student:</label>
                            <select name="student_id" id="student-dropdown"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Generate Marksheet</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Mark Sheet Card --}}
        @if (isset($generated) && $generated && $marks && $student)
            <div id="generated-card" class="marksheet-card container py-4">

                <!-- Header Section: University Info -->
                <div class="university-info text-center mb-4">
                    <h3 class="university-name font-weight-bold text-primary">IQRA UNIVERSITY</h3>
                    <p class="university-address">1234 Main Street, City, Country</p>
                    <p class="university-phone">Phone: 123-456-7890</p>
                </div>

                <!-- Student Info and Profile Image Section -->
                <div class="row mb-4">
                    <!-- Left: Student Info -->
                    <div class="col-md-6">
                        <div class="student-info">
                            <p><strong>Name:</strong> {{ $student->name }}</p>
                            <p><strong>Roll No:</strong> {{ $student->roll_no }}</p>
                            <p><strong>Class:</strong> {{ $student->manageClass->name ?? 'N/A' }}</p>
                            <p><strong>Section:</strong> {{ $student->manageSection->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Right: Profile Image -->
                    <div class="col-md-6 text-center">
                        <div class="profile-img-container">
                            <img class="profile-img rounded border border-primary"
                                src="{{ $student->image ? asset('storage/' . $student->image) : asset('assets/images/student_profile.png') }}"
                                alt="Profile Image" style="width: 130px; height: 130px; object-fit: cover;">
                        </div>
                    </div>
                </div>

                <!-- Marks Section -->
                <div class="marksheet-body">
                    <h4 class="marksheet-title text-center">Student Marksheet</h4>
                    <div class="exam-info text-center mb-4">
                        @if ($marks->isNotEmpty() && $marks->first()->exam)
                            <p class="exam-term">Exam Term: {{ $marks->first()->exam->name }}
                                ({{ \Carbon\Carbon::parse($marks->first()->exam->exam_date)->format('d M, Y') }})</p>
                        @else
                            <p class="exam-term">Exam Term: N/A</p>
                        @endif
                    </div>

                    <!-- Marks Table -->
                    <table class="marks-table table table-bordered">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Total Marks</th>
                                <th>Obtained</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($marks as $mark)
                                <tr>
                                    <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                                    <td>{{ $mark->total_marks }}</td>
                                    <td>{{ $mark->obtained_marks }}</td>
                                    <td>{{ number_format($mark->percentage, 2) }}%</td>
                                    <td>{{ $mark->grade }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Print Button -->
                <div class="text-center">
                    <button type="button" class="btn btn-primary" onclick="printCard()">Print Marksheet</button>
                </div>

            </div>
        @endif


    </div>

    <!-- Print Function -->
    <script>
        function printCard() {
            var printContent = document.getElementById('generated-card').innerHTML;
            var originalContent = document.body.innerHTML;

            document.body.innerHTML = printContent;
            window.print();
            document.body.innerHTML = originalContent;
        }
    </script>

    <!-- AJAX Dropdowns -->
    <script>
        $(document).ready(function() {
            $('#class-dropdown').on('change', function() {
                let classId = $(this).val();
                $('#section-dropdown').html('<option value="">Loading...</option>');
                $('#student-dropdown').html('<option value="">Select</option>');

                if (classId) {
                    $.get(`/get-sections-by-class/${classId}`, function(sections) {
                        console.log('Sections:', sections); // Add this line
                        let options = '<option value="">Select</option>';
                        sections.forEach(function(section) {
                            options +=
                                `<option value="${section.id}">${section.name}</option>`;
                        });
                        $('#section-dropdown').html(options);
                    });
                }
            });

            $('#section-dropdown').on('change', function() {
                let sectionId = $(this).val();
                $('#student-dropdown').html('<option value="">Loading...</option>');

                if (sectionId) {
                    $.get(`/get-students-by-section/${sectionId}`, function(students) {
                        console.log('Students:', students); // Add this line
                        let options = '<option value="">Select</option>';
                        students.forEach(function(student) {
                            options +=
                                `<option value="${student.id}">${student.name} (${student.roll_no})</option>`;
                        });
                        $('#student-dropdown').html(options);
                    });
                }
            });

        });
    </script>

    {{-- Mark Sheet CSS --}}
    <style>
        /* Main Marksheet Card */
        .marksheet-card {
            max-width: 900px;
            margin: 30px auto;
            padding: 30px;
            background-color: #f4f9fc;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Header Section: University Info */
        .marksheet-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .university-info {
            text-align: left;
            flex: 1;
        }

        .university-name {
            font-size: 32px;
            font-weight: bold;
            color: #0052cc;
        }

        .university-address,
        .university-phone {
            font-size: 14px;
            color: #555;
        }

        /* Student Profile Section */
        .student-profile {
            display: flex;
            justify-content: space-between;
            /* Positions text and image on opposite sides */
            align-items: center;
            /* Vertically aligns the content */
            margin-bottom: 20px;
            /* Adds spacing below the profile */
        }

        .student-info {
            flex: 1;
            /* Takes available space */
            text-align: left;
            /* Aligns text to the left */
            padding-right: 20px;
            /* Adds some space between text and image */
        }

        /* Profile Image Section (Right Side) */
        .profile-img-container {
            flex-shrink: 0;
            /* Prevents the image from shrinking */
            text-align: right;
            /* Aligns the image to the right */
        }

        /* Image Styling: Square shape */
        .profile-img {
            width: 130px;
            /* Fixed width */
            height: 130px;
            /* Fixed height */
            object-fit: cover;
            /* Ensures image fits within square without distortion */
            border: 3px solid #0052cc;
            /* Adds a border to the image */
        }

        .student-details p {
            font-size: 16px;
            color: #333;
            margin: 5px 0;
        }

        /* Body Section: Marks */
        .marksheet-body {
            margin-top: 30px;
        }

        .marksheet-title {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            color: #056575;
            margin-bottom: 15px;
        }

        .exam-info {
            text-align: center;
            margin-bottom: 20px;
        }

        .exam-term {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }

        /* Table Design */
        .marks-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .marks-table th,
        .marks-table td {
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }

        .marks-table th {
            background-color: #0052cc;
            color: white;
            font-weight: bold;
        }

        .marks-table tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        .marks-table tbody tr:nth-child(even) {
            background-color: #f1f1f1;
        }

        .marks-table tbody tr:hover {
            background-color: #e6f7ff;
        }

        /* Print Button */
        .btn-print {
            background-color: #0052cc;
            color: white;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-print:hover {
            background-color: #003f8c;
        }

        /* Media Query for Print */
        @media print {

            /* Remove unnecessary elements for print */
            body * {
                visibility: hidden;
            }

            .marksheet-card,
            .marksheet-card * {
                visibility: visible;
            }

            .marksheet-card {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
                padding: 20px;
            }

            /* Ensure print-friendly fonts and sizes */
            .marksheet-card {
                font-size: 14px;
                /* Adjust font size for better printing */
            }

            .marksheet-header {
                display: block;
            }

            .student-profile {
                display: block;
            }

            .student-info,
            .profile-img-container {
                margin-bottom: 15px;
            }

            .marksheet-title {
                font-size: 22px;
                font-weight: bold;
                text-align: center;
            }

            .marks-table th,
            .marks-table td {
                font-size: 14px;
                /* Adjust table font size for print */
                padding: 10px;
            }
        }
    </style>

@endsection
