@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Salary Grades</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <div class="position-relative text-gray-500 flex-align gap-4 text-13">
                    <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                        data-bs-toggle="modal" data-bs-target="#addSalaryGradeModal">
                        Add Salary Grade
                    </button>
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
                                    <!-- Edit Button - Opens Edit Modal -->
                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editSalaryGradeModal{{ $grade->id }}">
                                        Edit
                                    </button>

                                    <button type="button"
                                        class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#viewSalaryGradeModal{{ $grade->id }}">
                                        View
                                    </button>


                                    <!-- Delete Button - Opens Delete Modal -->
                                    <button type="button"
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteSalaryGradeModal{{ $grade->id }}">
                                        Delete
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


        {{-- Edit Modal --}}
        @foreach ($salaryGrades as $grade)
            <div class="modal fade top-modal" id="editSalaryGradeModal{{ $grade->id }}" tabindex="-1"
                aria-labelledby="editSalaryGradeModalLabel{{ $grade->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('payroll.salary_grade.update', $grade->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title text-white" id="editSalaryGradeModalLabel{{ $grade->id }}">Edit
                                    Salary Grade
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body row">

                                <!-- Staff Type Dropdown -->
                                <div class="col-md-6 mb-3">
                                    <label for="edit_staff_type_{{ $grade->id }}" class="form-label">Staff Type</label>
                                    <select class="form-select staff-type-select" name="staff_type"
                                        data-target="{{ $grade->id }}" required>

                                        <option value="">Select Type</option>
                                        <option value="teacher" {{ $grade->staff->type === 'teacher' ? 'selected' : '' }}>
                                            Teacher</option>
                                        <option value="accountant"
                                            {{ $grade->staff->type === 'accountant' ? 'selected' : '' }}>Accountant
                                        </option>
                                    </select>
                                </div>

                                <!-- Staff Dropdown -->
                                <div class="col-md-6 mb-3">
                                    <label for="edit_staff_id_{{ $grade->id }}" class="form-label">Staff Member</label>
                                    <select class="form-select" id="edit_staff_id_{{ $grade->id }}" name="staff_id"
                                        required>
                                        <option value="{{ $grade->staff->id }}">{{ $grade->staff->name }}</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="basic_salary{{ $grade->id }}" class="form-label">Basic Salary</label>
                                    <input type="number" class="form-control" id="basic_salary{{ $grade->id }}"
                                        name="basic_salary" value="{{ $grade->basic_salary }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="house_rent{{ $grade->id }}" class="form-label">House Rent</label>
                                    <input type="number" class="form-control" id="house_rent{{ $grade->id }}"
                                        name="house_rent" value="{{ $grade->house_rent }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="transport_allowance{{ $grade->id }}" class="form-label">Transport
                                        Allowance</label>
                                    <input type="number" class="form-control"
                                        id="transport_allowance{{ $grade->id }}" name="transport_allowance"
                                        value="{{ $grade->transport_allowance }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="medical_allowance{{ $grade->id }}" class="form-label">Medical
                                        Allowance</label>
                                    <input type="number" class="form-control" id="medical_allowance{{ $grade->id }}"
                                        name="medical_allowance" value="{{ $grade->medical_allowance }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="overtime_hourly_rate{{ $grade->id }}" class="form-label">Overtime
                                        Hourly Rate</label>
                                    <input type="number" class="form-control"
                                        id="overtime_hourly_rate{{ $grade->id }}" name="overtime_hourly_rate"
                                        value="{{ $grade->overtime_hourly_rate }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="overtime_total_hours{{ $grade->id }}" class="form-label">Overtime
                                        Total Hours</label>
                                    <input type="number" class="form-control"
                                        id="overtime_total_hours{{ $grade->id }}" name="overtime_total_hours"
                                        value="{{ $grade->overtime_total_hours }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="total_deduction{{ $grade->id }}" class="form-label">Total
                                        Deduction</label>
                                    <input type="number" class="form-control" id="total_deduction{{ $grade->id }}"
                                        name="total_deduction" value="{{ $grade->total_deduction }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-main">Update Salary Grade</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach


        <!-- Delete Salary Grade Modal -->
        @foreach ($salaryGrades as $grade)
            <div class="modal fade" id="deleteSalaryGradeModal{{ $grade->id }}" tabindex="-1"
                aria-labelledby="deleteSalaryGradeModalLabel{{ $grade->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="deleteSalaryGradeModalLabel{{ $grade->id }}">Delete
                                Salary
                                Grade</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="{{ route('payroll.salary_grade.destroy', $grade->id) }}" method="POST">
                            @csrf
                            @method('DELETE') <!-- This makes it a DELETE request -->
                            <div class="modal-body">
                                <p>Are you sure you want to delete the salary grade of
                                    <strong>{{ $grade->staff->name }}</strong>?
                                </p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach


        <!-- View Salary Grade Modal -->
        @foreach ($salaryGrades as $grade)
            <div class="modal fade" id="viewSalaryGradeModal{{ $grade->id }}" tabindex="-1"
                aria-labelledby="viewSalaryGradeModalLabel{{ $grade->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="viewSalaryGradeModalLabel{{ $grade->id }}">Detail
                                Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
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


        <!-- Add Salary Grade Modal -->
        <div class="modal fade top-modal" id="addSalaryGradeModal" tabindex="-1"
            aria-labelledby="addSalaryGradeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('payroll.salary_grade.store') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title text-white" id="addSalaryGradeModalLabel">Add Salary Grade</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body row">

                            <!-- Staff Type -->
                            <div class="col-md-6 mb-3">
                                <label for="staff_type" class="form-label">Staff Type</label>
                                <select class="form-select" id="staff_type" required>
                                    <option value="">Select Type</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="accountant">Accountant</option>
                                </select>
                            </div>

                            <!-- Staff Dropdown (Dynamic) -->
                            <div class="col-md-6 mb-3">
                                <label for="staff_id" class="form-label">Staff Member</label>
                                <select class="form-select" id="staff_id" name="staff_id" required>
                                    <option value="" selected disabled>Select Staff</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="basic_salary" class="form-label">Basic Salary</label>
                                <input type="number" class="form-control" id="basic_salary" name="basic_salary"
                                    required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="house_rent" class="form-label">House Rent</label>
                                <input type="number" class="form-control" id="house_rent" name="house_rent" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="transport_allowance" class="form-label">Transport Allowance</label>
                                <input type="number" class="form-control" id="transport_allowance"
                                    name="transport_allowance" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="medical_allowance" class="form-label">Medical Allowance</label>
                                <input type="number" class="form-control" id="medical_allowance"
                                    name="medical_allowance" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="overtime_hourly_rate" class="form-label">Overtime Hourly Rate</label>
                                <input type="number" class="form-control" id="overtime_hourly_rate"
                                    name="overtime_hourly_rate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="overtime_total_hours" class="form-label">Overtime Total Hours</label>
                                <input type="number" class="form-control" id="overtime_total_hours"
                                    name="overtime_total_hours" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="total_deduction" class="form-label">Total Deduction</label>
                                <input type="number" class="form-control" id="total_deduction" name="total_deduction"
                                    required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Salary Grade</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Add Modal Script for dynamic staff fetching -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const staffTypeSelect = document.getElementById('staff_type');
                const staffSelect = document.getElementById('staff_id');

                staffTypeSelect.addEventListener('change', function() {
                    const staffType = this.value;
                    staffSelect.innerHTML = '<option value="">Loading...</option>';

                    fetch(`/get-staff-by-type/${staffType}`)
                        .then(response => response.json())
                        .then(data => {
                            staffSelect.innerHTML = '<option value="">Select Staff</option>';
                            data.forEach(staff => {
                                const option = document.createElement('option');
                                option.value = staff.id;
                                option.text = staff.name;
                                staffSelect.appendChild(option);
                            });
                        })
                        .catch(() => {
                            staffSelect.innerHTML = '<option value="">Failed to load staff</option>';
                        });
                });
            });
        </script>

        <!-- Edit Modal Script for dynamic staff fetching -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll(".staff-type-select").forEach(function(selectElement) {
                    selectElement.addEventListener("change", function() {
                        const staffType = this.value;
                        const gradeId = this.getAttribute("data-target");
                        const staffSelect = document.getElementById(`edit_staff_id_${gradeId}`);

                        staffSelect.innerHTML = '<option value="">Loading...</option>';

                        fetch(`/get-staff-by-type/${staffType}`)
                            .then(response => response.json())
                            .then(data => {
                                staffSelect.innerHTML = '<option value="">Select Staff</option>';
                                data.forEach(staff => {
                                    const option = document.createElement('option');
                                    option.value = staff.id;
                                    option.text = staff.name;
                                    staffSelect.appendChild(option);
                                });
                            })
                            .catch(() => {
                                staffSelect.innerHTML =
                                    '<option value="">Failed to load staff</option>';
                            });
                    });
                });
            });
        </script>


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
