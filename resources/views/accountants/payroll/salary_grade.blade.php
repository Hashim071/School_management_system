@extends('layouts.accountant_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('accountants.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Salary Grades</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <div class="position-relative text-gray-500 flex-align gap-4 text-13">

                </div>
            </div>
        </div>
        <!-- Breadcrumb End -->


        <!-- Salary Grade List -->
        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">Name</th>
                            <th class="h6 text-gray-300">Staff Type</th>
                            <th class="h6 text-gray-300">Basic Salary</th>
                            <th class="h6 text-gray-300">House Rent</th>
                            <th class="h6 text-gray-300">Hourly Rate</th>
                            <th class="h6 text-gray-300">Gross Salary</th>
                            <th class="h6 text-gray-300">Net Salary</th>
                            <th class="h6 text-gray-300">Deduction</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salaryGrades as $grade)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->staff->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->staff->staff_type }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->basic_salary }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->house_rent }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->overtime_hourly_rate }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->gross_salary }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->net_salary }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $grade->total_deduction }}</span></td>
                                <td>


                                    <button type="button"
                                        class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewSalaryGradeModal{{ $grade->id }}">
                                        View
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $salaryGrades->links() }}
            </div>
        </div>

        <!-- View Salary Grade Modal -->
        @foreach ($salaryGrades as $grade)
            <div class="modal fade" id="viewSalaryGradeModal{{ $grade->id }}" tabindex="-1"
                aria-labelledby="viewSalaryGradeModalLabel{{ $grade->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="viewSalaryGradeModalLabel{{ $grade->id }}">Detail
                                Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table" id="salaryGradeTable{{ $grade->id }}">
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $grade->staff->name }}</td>
                                    <th>Grade Name</th>
                                    <td>{{ $grade->staff->staff_type }}</td>
                                </tr>
                                <tr>
                                    <th>Basic Salary</th>
                                    <td>{{ $grade->basic_salary }}</td>
                                    <th>House Rent</th>
                                    <td>{{ $grade->house_rent }}</td>
                                </tr>
                                <tr>
                                    <th>Transport Allowance</th>
                                    <td>{{ $grade->transport_allowance }}</td>
                                    <th>Medical Allowance</th>
                                    <td>{{ $grade->medical_allowance }}</td>
                                </tr>
                                <tr>
                                    <th>Overtime Total Hours</th>
                                    <td>{{ $grade->overtime_total_hours }}</td>
                                    <th>Total Allowance</th>
                                    <td>{{ $grade->total_allowance }}</td>
                                </tr>
                                <tr>
                                    <th>Hourly Rate</th>
                                    <td>{{ $grade->overtime_hourly_rate }}</td>
                                    <th>Gross Salary</th>
                                    <td>{{ $grade->gross_salary }}</td>
                                </tr>
                                <tr>
                                    <th>Total Deduction</th>
                                    <td>{{ $grade->total_deduction }}</td>
                                    <th>Net Salary</th>
                                    <td>{{ $grade->net_salary }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary"
                                onclick="printSalaryGrade({{ $grade->id }})">Print</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach


        {{-- PrintSalaryGrade Script --}}
        <script>
            function printSalaryGrade(gradeId) {
                var printContent = document.getElementById('salaryGradeTable' + gradeId).outerHTML;
                var printWindow = window.open('', '', 'height=600,width=800');

                // Write the modal content with the same styling
                printWindow.document.write('<html><head>');
                printWindow.document.write('<title>Salary Grade Details</title>');
                printWindow.document.write('<style>'); // Add CSS styles to make it look like the modal
                printWindow.document.write('.modal-header { background-color: #5f4b8b; color: white; }');
                printWindow.document.write('.table { width: 100%; border-collapse: collapse; }');
                printWindow.document.write('.table th, .table td { padding: 8px; text-align: left; border: 1px solid #ddd; }');
                printWindow.document.write('.table th { background-color: #f4f4f9; font-weight: bold; }');
                printWindow.document.write('.modal-body { padding: 15px; }');
                printWindow.document.write('.modal-footer { padding: 15px; text-align: right; }');
                printWindow.document.write('</style>');
                printWindow.document.write('</head><body>');
                printWindow.document.write('<h1>Salary Grade Details</h1>');
                printWindow.document.write(printContent); // Insert the table content
                printWindow.document.write('</body></html>');

                printWindow.document.close();
                printWindow.print(); // Trigger print dialog
            }
        </script>

    </div>

    {{-- View Button CSS --}}
    <style>
        .modal-header {
            background-color: #5f4b8b;
            color: white;
        }

        .table th {
            background-color: #f4f4f9;
            font-weight: bold;
        }

        .table td {
            font-size: 14px;
        }
    </style>
@endsection
