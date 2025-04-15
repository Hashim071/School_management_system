@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Generate Student Card</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Card Generator Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('student_cards.generate') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="search-input">
                                <label for="class_id" class="text-gray-600 text-13">Select Class:</label>
                                <select id="class_id" name="class_id" class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                    <option value="">Select Class</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="search-input mt-3">
                                <label for="section_id" class="text-gray-600 text-13">Select Section:</label>
                                <select name="section_id" id="section_id" class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                    <option value="">Select Section</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="search-input mt-3">
                                <label for="student_id" class="text-gray-600 text-13">Select Student:</label>
                                <select name="student_id" id="student_id" class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                    <option value="">Select Student</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="search-input mt-3">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Generate Card</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Generated Card Preview -->
        @if (isset($generated) && $generated)
            <div id="generated-card" class="card mt-24 p-4 bg-light"
                style="max-width: 500px; margin: auto; border: 3px solid #0052cc;">
                <!-- Card Header with School Name -->
                <div class="d-flex justify-content-between align-items-center"
                    style="background-color:  #056575fb; color: white; padding: 10px;">
                    <div>
                        <h4 class="mt-8 mb-3" style="font-weight: bold; text-align: center; color: white;">Windsor Park High
                            School</h4>
                    </div>
                    <div style="font-size: 12px;">
                        <p><strong>Address: </strong>{{ $student->address }}</p> <!-- Student Address -->
                        <p><strong>Phone: </strong>{{ $student->phone_number }}</p> <!-- Student Phone -->
                    </div>
                </div>


                <!-- Profile Image & Details -->
                <div class="row mt-3 align-items-center">
                    <div class="col-md-4 text-center">
                        <div
                            style="border: 5px solid #2e3192; padding: 5px; display: inline-block; clip-path: polygon(25% 6.7%, 75% 6.7%, 100% 50%, 75% 93.3%, 25% 93.3%, 0% 50%);">
                            @if ($student->image)
                                <img src="{{ asset('storage/' . $student->image) }}" width="130" height="130"
                                    style="object-fit: cover;" class="rounded">
                            @else
                                <img src="{{ asset('assets/images/student_profile.png') }}" width="130" height="130"
                                    style="object-fit: cover;" class="rounded">
                            @endif
                        </div>
                    </div>

                    <!-- Student Details -->
                    <div class="col-md-8">
                        <h3
                            style="background-color: #06aac0; color: white; font-weight: bold; font-size: 16px; padding: 1px 10px; border-radius: 30px; display: inline-block;">
                            Name: {{ strtoupper($student->name) }}
                        </h3>
                        {{-- <p><strong>Student ID: </strong>{{ $card->card_number }}</p> --}}
                        <p><strong>Class: </strong>{{ $student->manageClass->name ?? 'N/A' }}</p>
                        <p><strong>Section: </strong>{{ $student->manageSection->name ?? 'N/A' }}</p>
                        <p><strong>Roll No: </strong>{{ $student->roll_no }}</p>
                        <p><strong>Gender: </strong>{{ $student->gender }}</p>
                        <p><strong>Birth Date: </strong>{{ \Carbon\Carbon::parse($student->birthday)->format('d M, Y') }}
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div style="text-align: center; margin-top: 5px; background-color: #056575fb; color: white; padding: 10px;">
                    <p style="font-weight: bold;">Principal Signature</p>
                </div>
            </div>

            <!-- Print Button -->
            <div class="text-center mt-3">
                <button type="button" class="btn btn-secondary" onclick="printCard()">Print Card</button>
            </div>
        @endif
    </div>



    <script>
        document.getElementById('class_id').addEventListener('change', function() {
            let classId = this.value;

            // Fetch sections
            fetch('{{ route('student_cards.fetch_sections') }}?class_id=' + classId)
                .then(res => res.json())
                .then(data => {
                    const sectionDropdown = document.getElementById('section_id');
                    sectionDropdown.innerHTML = '<option value="">Select Section</option>';
                    data.forEach(section => {
                        sectionDropdown.innerHTML +=
                            `<option value="${section.id}">${section.name}</option>`;
                    });
                });

            // Fetch students
            fetch('{{ route('student_cards.fetch_by_class') }}?class_id=' + classId)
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
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f4f4f4;
                    }
                    .card {
                        border: 3px solid #0052cc;
                        max-width: 500px;
                        margin: auto;
                        padding: 15px;
                        background-color: #fff;
                    }
                    .card-header {
                        background-color: #0052cc;
                        color: white;
                        padding: 10px;
                    }
                    .card-footer {
                        background-color: #032c6d;
                        color: white;
                        padding: 10px;
                        text-align: center;
                    }
                    .card .row {
                        margin-top: 20px;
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
