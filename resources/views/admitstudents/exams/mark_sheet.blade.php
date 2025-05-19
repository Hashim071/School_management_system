@extends('layouts.student_layout')

@section('content')
    <div class="dashboard-body">

        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admitstudents.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Mark Sheet</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <div class="card mt-24">
            <div class="card-body">

                <!-- Academic Session Dropdown -->
                <div class="search-input">
                    <label for="academic_session" class="text-gray-600 text-13">Select Academic Session</label>
                    <select id="academic_session" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8"
                        onchange="filterMarks()">
                        <option value="">Select Session</option>
                        @foreach ($academicSessions as $session)
                            <option value="{{ $session->id }}">{{ $session->session_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Exam Dropdown -->
                <div class="search-input">
                    <label for="exam" class="text-gray-600 text-13">Select Exam</label>
                    <select id="exam" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8"
                        onchange="filterMarks()">
                        <option value="">Select Exam</option>
                        @foreach ($exams as $exam)
                            <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Student Information (Below Select Dropdowns) -->
                <div class="student-info mt-4">
                    <p><strong>Name: </strong>{{ $student->name }}</p>
                    <p><strong>Class: </strong>{{ $student->manageClass->name ?? 'N/A' }}</p>
                    <p><strong>Section: </strong>{{ $student->manageSection->name ?? 'N/A' }}</p>
                    <p><strong>Roll Number: </strong>{{ $student->roll_no ?? 'N/A' }}</p>
                </div>

                <!-- Mark Sheets -->
                <div id="marksheets-container">
                    @foreach ($marks as $examId => $examMarks)
                        @php
                            $exam = $examMarks->first()->exam; // Get exam object from the first mark entry
                            $examTypeClass = ''; // Default class for exams

                            // Check the exam type and set a class
                            if ($exam->name == 'Mid Term') {
                                $examTypeClass = 'mid-term'; // Assign class for Mid Term exams
                            } elseif ($exam->name == 'Final Term') {
                                $examTypeClass = 'final-term'; // Assign class for Final Term exams
                            }
                        @endphp

                        <div class="marksheet-card container py-4 mb-5 border rounded exam-card {{ $examTypeClass }}"
                            data-exam-id="{{ $exam->id }}">

                            <div class="exam-info text-center mb-3">
                                <h4 class="text-primary">{{ $exam->name ?? 'Exam' }} Marksheet</h4>
                                <p>{{ $exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->format('d M, Y') : 'Date N/A' }}
                                </p>
                            </div>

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
                                    @foreach ($examMarks as $mark)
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
                    @endforeach
                </div>

                <!-- Total Summary -->
                <div class="total-summary mt-4">
                    @php
                        $totalMarks = 0;
                        $totalObtainedMarks = 0;
                        $totalPercentage = 0;
                        $totalSubjects = 0;
                    @endphp

                    @foreach ($marks as $examId => $examMarks)
                        @foreach ($examMarks as $mark)
                            @php
                                $totalMarks += $mark->total_marks;
                                $totalObtainedMarks += $mark->obtained_marks;
                                $totalPercentage += $mark->percentage;
                                $totalSubjects++;
                            @endphp
                        @endforeach
                    @endforeach

                    @php
                        $averagePercentage = ($totalPercentage / $totalSubjects);
                    @endphp

                    <div class="summary-row">
                        <span><strong>Total Marks :</strong> {{ number_format($totalMarks, 2) }}</span>
                        <span><strong>Total Obtained Marks :</strong> {{ number_format($totalObtainedMarks, 2) }}</span>
                        <span><strong>Total Average Marks :</strong> {{ number_format($totalObtainedMarks, 2) }}</span>
                        <span><strong>Total Average Marks (%) :</strong> {{ number_format($averagePercentage, 2) }}%</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Filter Marks based on selected Academic Session and Exam
        function filterMarks() {
            var selectedSession = document.getElementById('academic_session').value;
            var selectedExam = document.getElementById('exam').value;

            // Hide all cards first
            var allCards = document.querySelectorAll('.exam-card');
            allCards.forEach(function(card) {
                card.style.display = 'none';
            });

            // Show the cards that match the selected filters
            var selectedCards = document.querySelectorAll('.exam-card[data-exam-id="' + selectedExam + '"]');
            selectedCards.forEach(function(card) {
                card.style.display = 'block';
            });
        }
    </script>

    <style>
        /* Optional CSS for styling */
        .marks-table th {
            background-color: #123353;
            color: #fcfcfc;
            font-weight: bold;
        }

        .student-info {
            margin-bottom: 20px;
            background-color: #f7f7f7;
            padding: 10px;
            border-radius: 5px;
        }

        .total-summary {
            background-color: #f0f8ff;
            padding: 10px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .summary-row span {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
        }

        /* Change background color of Mid Term exams */
        .mid-term {
            background-color: #ffcc00;
            border: 2px solid #ff9900;
        }

        /* Change background color of Final Term exams */
        .final-term {
            background-color: #0044cc;
            border: 2px solid #003366;
        }
    </style>
@endsection
