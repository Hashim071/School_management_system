@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="index.html" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Marks Entry</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Marks Entry Search Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('marks_entry.search') }}" method="GET" class="search-input-form">
                    <div class="search-input">
                        <label for="class_id" class="text-gray-600 text-13">Select Class:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="class_id" required>
                            <option value="">Select Class</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}" @if ($class->id == old('class_id', $classId ?? '')) selected @endif>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-input">
                        <label for="exam_id" class="text-gray-600 text-13">Select Exam:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="exam_id" required>
                            <option value="">Select Exam</option>
                            @foreach ($exams as $exam)
                                <option value="{{ $exam->id }}" @if ($exam->id == old('exam_id', $examId ?? '')) selected @endif>
                                    {{ $exam->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-input">
                        <label for="subject_id" class="text-gray-600 text-13">Select Subject:</label>
                        <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="subject_id" required>
                            <option value="">Select Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" @if ($subject->id == old('subject_id', $subjectId ?? '')) selected @endif>
                                    {{ $subject->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="search-input">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Marks Entry Search Form End -->

        @if (isset($students))
            <form action="{{ route('marks_entry.store') }}" method="POST">
                @csrf
                <input type="hidden" name="class_id" value="{{ $classId }}">
                <input type="hidden" name="exam_id" value="{{ $examId }}">
                <input type="hidden" name="subject_id" value="{{ $subjectId }}">

                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Obtained Marks</th>
                                    <th>Total Marks</th>
                                    <th>Percentage</th>
                                    <th>Grades</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($students as $student)
                                    @php
                                        $existingMark = $marksData[$student->id] ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ $student->name }}</td>
                                        <td>
                                            <input type="number" name="marks[{{ $loop->index }}][obtained_marks]"
                                                class="form-control obtained-marks" required
                                                value="{{ $existingMark->obtained_marks ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="number" name="marks[{{ $loop->index }}][total_marks]"
                                                class="form-control total-marks" required
                                                value="{{ $existingMark->total_marks ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="text" name="marks[{{ $loop->index }}][percentage]"
                                                class="form-control percentage" readonly
                                                value="{{ isset($existingMark) ? number_format(($existingMark->obtained_marks / $existingMark->total_marks) * 100, 2) . '%' : '' }}">
                                        </td>
                                        <td>
                                            <input type="text" name="marks[{{ $loop->index }}][grade]"
                                                class="form-control grade" readonly
                                                value="{{ $existingMark->grade ?? '' }}">
                                        </td>
                                        <input type="hidden" name="marks[{{ $loop->index }}][student_id]"
                                            value="{{ $student->id }}">
                                    </tr>
                                @endforeach
                            </tbody>


                        </table>

                        <button type="submit" class="btn btn-primary rounded-pill py-9 w-100">Save Marks</button>
                    </div>
                </div>
            </form>
        @endif

        <!-- Display the entered data below -->
        @if (isset($marksData) && $marksData->count() > 0)
            <div class="card mt-24">
                <div class="card-body p-0 overflow-x-auto">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Name</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Exam</th>
                                <th class="h6 text-gray-300">Subject</th>
                                <th class="h6 text-gray-300">Total Marks</th>
                                <th class="h6 text-gray-300">Obtained Marks</th>
                                <th class="h6 text-gray-300">Percentage</th>
                                <th class="h6 text-gray-300">Grade</th>
                                {{-- <th class="h6 text-gray-300">Actions</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($marksData as $mark)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $mark->id }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($mark->student)->name ?? 'No name available' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($mark->student->manageClass)->name ?? 'No class available' }}</span>
                                    </td>

                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($mark->exam)->name ?? 'No exam available' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ optional($mark->subject)->name ?? 'No subject available' }}
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $mark->total_marks }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $mark->obtained_marks }}</td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ number_format($mark->percentage, 2) }}%</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $mark->grade }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        @endif
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('input[name^="marks"]').forEach(function(input) {
                input.addEventListener("input", function() {
                    let row = this.closest("tr");

                    let obtainedMarksInput = row.querySelector('.obtained-marks');
                    let totalMarksInput = row.querySelector('.total-marks');
                    let percentageInput = row.querySelector('.percentage');
                    let gradeInput = row.querySelector('.grade');

                    let obtainedMarks = parseFloat(obtainedMarksInput.value) || 0;
                    let totalMarks = parseFloat(totalMarksInput.value) ||
                        1; // Avoid division by zero

                    if (totalMarks > 0) {
                        let percentage = ((obtainedMarks / totalMarks) * 100).toFixed(2);
                        percentageInput.value = percentage + "%";

                        // Determine Grade
                        let grade = "";
                        if (percentage < 40) grade = "F";
                        else if (percentage >= 40 && percentage < 50) grade = "D";
                        else if (percentage >= 50 && percentage < 60) grade = "C";
                        else if (percentage >= 60 && percentage < 70) grade = "B";
                        else if (percentage >= 70 && percentage < 80) grade = "A";
                        else grade = "A+";

                        gradeInput.value = grade;
                    } else {
                        percentageInput.value = "";
                        gradeInput.value = "";
                    }
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const classSelect = document.querySelector('select[name="class_id"]');
            const subjectSelect = document.querySelector('select[name="subject_id"]');

            classSelect.addEventListener('change', function() {
                const classId = this.value;
                subjectSelect.innerHTML = '<option value="">Loading...</option>';

                fetch(`/get-subjects/${classId}`)
                    .then(response => response.json())
                    .then(data => {
                        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
                        data.forEach(subject => {
                            const option = document.createElement('option');
                            option.value = subject.id;
                            option.textContent = subject.name;
                            subjectSelect.appendChild(option);
                        });
                    });
            });
        });
    </script>



@endsection
