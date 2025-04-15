@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Admit Card Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('admit_cards.generate') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="exam_id" class="text-gray-600 text-13">Select Exam:</label>
                            <select id="exam_id" name="exam_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select Exam</option>
                                @foreach ($exams as $exam)
                                    <option value="{{ $exam->id }}" {{ old('exam_id') == $exam->id ? 'selected' : '' }}>
                                        {{ $exam->name }} - {{ $exam->exam_date }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="class_id" class="text-gray-600 text-13">Select Class:</label>
                            <select id="class_id" name="class_id" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="section_id" class="text-gray-600 text-13">Select Section:</label>
                            <select name="section_id" id="section_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Section</option>
                            </select>
                        </div>

                        <div class="col-md-4 mt-3">
                            <label for="student_id" class="text-gray-600 text-13">Select Student:</label>
                            <select name="student_id" id="student_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Student</option>
                            </select>
                        </div>
                    </div>

                    <div class="search-input mt-3">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Generate Admit Card</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Generated Admit Card Preview -->
        @if (isset($generated) && $generated)
            <div id="generated-card" class="card mt-24 p-4 bg-light"
                style="max-width: 900px; margin: auto; border: 3px solid #0052cc; display: flex; flex-wrap: wrap; border-radius: 10px; background-color: #f0f8ff;">
                <!-- Left Side - Student Details -->
                <div style="flex: 1; padding: 20px; border-right: 2px solid #0052cc;">
                    <div class="text-center">
                        <h4 style="font-weight: bold; color: #056575; font-size: 24px;">IQRA UNIVERSITY</h4>
                        <p style="font-size: 14px;">1234 Main Street, City, Country</p>
                        <p style="font-size: 14px;">Phone: 123-456-7890</p>
                    </div>

                    <div class="text-center mt-4"
                        style="display: flex; align-items: center; justify-content: center; flex-direction: row-reverse;">
                        <!-- Profile Image on the Right -->
                        <div style="border: none; padding: 0; display: inline-block; margin-left: 20px;">
                            @if ($student->image)
                                <img src="{{ asset('storage/' . $student->image) }}" width="130" height="130"
                                    style="object-fit: cover; border: none; outline: none;" class="rounded">
                            @else
                                <img src="{{ asset('assets/images/student_profile.png') }}" width="130" height="130"
                                    style="object-fit: cover; border: none; outline: none;" class="rounded">
                            @endif
                        </div>

                        <!-- Student Details on the Left -->
                        <div style="flex-grow: 1; padding-right: 20px; text-align: left;">
                            <p><strong>Name: </strong>{{ $student->name }}</p>
                            <p><strong>Roll No: </strong>{{ $student->roll_no }}</p>
                            <p><strong>Class: </strong>{{ $student->manageClass->name ?? 'N/A' }}</p>
                            <p><strong>Section: </strong>{{ $student->manageSection->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Exam Term and Subjects -->
                <div style="flex: 1; padding: 20px;">
                    <div class="text-center">
                        <h4 style="font-weight: bold; color: #056575; font-size: 24px;">Student Admit Card</h4>
                        <p style="font-size: 16px; font-weight: bold;">Exam Term: {{ $exam->name }}
                            ({{ \Carbon\Carbon::parse($exam->exam_date)->format('d M, Y') }})</p>
                    </div>

                    <div class="mt-4">
                        {{-- <h5 style="font-weight: bold;">Exams:</h5> --}}
                        <table class="table">
                            <thead>
                                <tr>
                                    {{-- <th>Course Code</th> --}}
                                    <th>Course Title</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($examSchedules as $schedule)
                                    <tr>
                                        {{-- <td>{{ $schedule->subject->code }}</td> --}}
                                        <td>{{ $schedule->subject->name }}</td>
                                        <td>{{ \Carbon\Carbon::parse($schedule->exam_date)->format('d M, Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} -
                                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}</td>
                                        <td>{{ $schedule->room_no }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Print Button -->
            <div class="text-center mt-3">
                <button type="button" class="btn btn-secondary" onclick="printCard()">Print Card</button>
            </div>
        @endif
    </div>

    <script>
        // Fetch sections based on the selected class
        document.getElementById('class_id').addEventListener('change', function() {
            let classId = this.value;

            // Fetch sections for the selected class
            fetch('{{ route('admit_cards.fetch_sections') }}?class_id=' + classId)
                .then(res => res.json())
                .then(data => {
                    const sectionDropdown = document.getElementById('section_id');
                    sectionDropdown.innerHTML = '<option value="">Select Section</option>';
                    data.forEach(section => {
                        sectionDropdown.innerHTML +=
                            `<option value="${section.id}">${section.name}</option>`;
                    });
                });

            // Fetch students for the selected class
            fetch('{{ route('admit_cards.fetch_students') }}?class_id=' + classId)
                .then(res => res.json())
                .then(data => {
                    const studentDropdown = document.getElementById('student_id');
                    studentDropdown.innerHTML = '<option value="">Select Student</option>';
                    data.forEach(student => {
                        studentDropdown.innerHTML +=
                            `<option value="${student.id}">${student.name}</option>`;
                    });
                });
        });

        function printCard() {
            var printContent = document.getElementById('generated-card');
            var printWindow = window.open('', '', 'height=600,width=800');

            var styles = `
                <style>
                    body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
                    .card { border: 3px solid #0052cc; max-width: 900px; margin: auto; padding: 15px; background-color: #fff; display: flex; }
                    .card .text-center { text-align: center; }
                    .card .mt-4 { margin-top: 20px; }
                    .card .card-header { background-color: #0052cc; color: white; padding: 10px; }
                    .card .card-footer { background-color: #032c6d; color: white; padding: 10px; text-align: center; }
                    .card .row { margin-top: 20px; }
                    .card .text-center img {
                        object-fit: cover;
                        width: 130px;
                        height: 130px;
                        border-radius: 10px;
                        border: none;
                        outline: none;
                    }
                    .table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 20px;
                    }
                    .table th, .table td {
                        padding: 8px 12px;
                        border: 1px solid #ddd;
                        text-align: left;
                    }
                    .table th {
                        background-color: #f4f4f9;
                        font-weight: bold;
                    }
                </style>
            `;

            printWindow.document.write('<html><head><title>Print Card</title>' + styles + '</head><body>');
            printWindow.document.write(printContent.innerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
    </script>
@endsection
