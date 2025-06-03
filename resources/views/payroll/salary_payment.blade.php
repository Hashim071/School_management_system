@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Salary Payment</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Staff Selection Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('payroll.salary_payment.index') }}" method="GET" class="search-input-form">
                    <div class="row mb-3">
                        <!-- Staff Type Dropdown -->
                        <div class="col-md-6">
                            <div class="search-input">
                                <label for="staff_type" class="text-gray-600 text-13">Select Staff Type:</label>
                                <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" id="staff_type_filter"
                                    required>
                                    <option value="">Select Type</option>
                                    <option value="teacher" {{ request()->get('type') == 'teacher' ? 'selected' : '' }}>
                                        Teacher</option>
                                    <option value="accountant"
                                        {{ request()->get('type') == 'accountant' ? 'selected' : '' }}>Accountant</option>
                                </select>
                            </div>
                        </div>

                        <!-- Staff Member Dropdown -->
                        <div class="col-md-6">
                            <div class="search-input">
                                <label for="staff_id" class="text-gray-600 text-13">Select Staff:</label>
                                <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="staff_id"
                                    id="staff_id_filter" required>
                                    <option value="">Select Staff</option>
                                    @if ($selectedStaff = $staff->where('id', request('staff_id'))->first())
                                        <option value="{{ $selectedStaff->id }}" selected>{{ $selectedStaff->name }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="search-input">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Salary Payment Form (Only when staff is selected) -->
        @if ($salaryDetails)
            <form action="{{ route('payroll.salary_payment.store') }}" method="POST" id="salary_form">
                @csrf
                <input type="hidden" name="staff_id" value="{{ $salaryDetails->staff_id }}">
                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th class="h6 text-gray-300">Staff Type</th>
                                    <th class="h6 text-gray-300">Salary Type</th>
                                    <th class="h6 text-gray-300">Basic Salary</th>
                                    <th class="h6 text-gray-300">House Rent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="text" name="staff_type" class="form-control"
                                            value="{{ $salaryDetails->staff->staff_type }}" required readonly></td>
                                    <td><input type="text" name="salary_type" class="form-control" value="Monthly"
                                            required></td>
                                    <td><input type="number" name="basic_salary" class="form-control"
                                            value="{{ $salaryDetails->basic_salary }}" required readonly></td>
                                    <td><input type="number" name="house_rent" class="form-control"
                                            value="{{ $salaryDetails->house_rent }}" required readonly></td>
                                </tr>
                                <tr>
                                    <th class="h6 text-gray-300">Transport Allowance</th>
                                    <th class="h6 text-gray-300">Medical Allowance</th>
                                    <th class="h6 text-gray-300">Over Time Hourly Rate</th>
                                    <th class="h6 text-gray-300">Over Time Total Hour</th>
                                </tr>
                                <tr>
                                    <td><input type="number" name="transport_allowance" class="form-control"
                                            value="{{ $salaryDetails->transport_allowance }}" required readonly></td>
                                    <td><input type="number" name="medical_allowance" class="form-control"
                                            value="{{ $salaryDetails->medical_allowance }}" required readonly></td>
                                    <td><input type="number" name="overtime_hourly_rate" class="form-control"
                                            value="{{ $salaryDetails->overtime_hourly_rate }}" required readonly></td>
                                    <td><input type="number" name="overtime_total_hour" class="form-control"
                                            value="{{ $salaryDetails->overtime_total_hours }}" required readonly></td>
                                </tr>
                                <tr>
                                    <th class="h6 text-gray-300">Total Allowance</th>
                                    <th class="h6 text-gray-300">Total Deduction</th>
                                    <th class="h6 text-gray-300">Gross Salary</th>
                                    <th class="h6 text-gray-300">Net Salary</th>
                                </tr>
                                <tr>
                                    <td><input type="number" name="total_allowance" class="form-control"
                                            value="{{ $salaryDetails->total_allowance }}" required readonly></td>
                                    <td><input type="number" name="total_deduction" class="form-control"
                                            value="{{ $salaryDetails->total_deduction }}" required readonly></td>
                                    <td><input type="number" name="gross_salary" class="form-control"
                                            value="{{ $salaryDetails->gross_salary }}" required readonly></td>
                                    <td><input type="number" name="net_salary" class="form-control"
                                            value="{{ $salaryDetails->net_salary }}" required readonly></td>
                                </tr>
                                <tr>
                                    <th class="h6 text-gray-300">Month</th>
                                    <th class="h6 text-gray-300">Payment Method</th>
                                    <th class="h6 text-gray-300">Bank Name</th>
                                    <th class="h6 text-gray-300">Cheque Number</th>
                                </tr>
                                <tr>
                                    <td><input type="text" name="month" class="form-control" value="January"
                                            required>
                                    </td>
                                    <td>
                                        <select class="form-control" name="payment_method" id="payment_method" required>
                                            <option value="cheque">Cheque</option>
                                            <option value="cash">Cash</option>
                                        </select>
                                    </td>
                                    <td id="bank_name_td" style="display: none;">
                                        <input type="text" name="bank_name" class="form-control" value="Bank Name"
                                            required>
                                    </td>
                                    <td id="cheque_number_td" style="display: none;">
                                        <input type="text" name="cheque_number" class="form-control"
                                            value="Cheque Number" required>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <button type="submit" class="btn btn-primary rounded-pill py-9 w-100">Save Salary
                            Payment</button>
                    </div>
                </div>
            </form>
        @endif


        @if ($errors->has('duplicate'))
            <div class="alert alert-danger">
                {{ $errors->first('duplicate') }}
            </div>
        @endif


        <!-- Salary Payment History -->
        @if ($salaryDetails)
            <div class="card mt-24">
                <div class="card-body p-0 overflow-x-auto">
                    <h4 class="mb-4 text-grey-300">Salary Payment History</h4>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">Photo</th>
                                <th class="h6 text-gray-300">Name</th>
                                <th class="h6 text-gray-300">Month</th>
                                <th class="h6 text-gray-300">Payment Method</th>
                                <th class="h6 text-gray-300">Total Allowance</th>
                                <th class="h6 text-gray-300">Total Deduction</th>
                                <th class="h6 text-gray-300">Gross Salary</th>
                                <th class="h6 text-gray-300">Net Salary</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($salaryHistory as $salary)
                                <tr>
                                    <td>
                                        @if ($salary->staff->photo)
                                            <img src="{{ asset('storage/' . $salary->staff->photo) }}" alt="Photo"
                                                style="width:40px; height:40px; border-radius:50%;">
                                        @else
                                            <span class="text-gray-300">N/A</span>
                                        @endif
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $salary->staff->name }}</span>
                                    </td>

                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $salary->month }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($salary->payment_method) }}</span>
                                    </td>

                                    {{-- For total allowance and deduction, you can add those fields in SalaryPayment model if stored --}}
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $salaryDetails->total_allowance ?? 'N/A' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $salaryDetails->total_deduction ?? 'N/A' }}</span>
                                    </td>

                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $salary->gross_salary }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $salary->net_salary }}</span>
                                    </td>

                                    <td>
                                        <!-- Edit Button -->
                                        <button
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editExamModal">
                                            Edit
                                        </button>

                                        <!-- View button triggers modal -->
                                        <button type="button"
                                            class="bg-success-50 text-gray-300 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#viewSalaryPaymentModal{{ $salary->id }}">
                                            View
                                        </button>

                                        <!-- Delete Button -->
                                        <button
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#deleteExamModal">
                                            Delete
                                        </button>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-gray-300">No salary payments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- View Salary Modal --}}
        @foreach ($salaryHistory as $salary)
            @php
                $grade = $salary->staff->salaryGrade;

                // Your formatted variables
                $month = 'January'; // or format from $salary->month
                $salaryType = 'Monthly';
                $basicSalary = number_format($grade->basic_salary ?? 50000, 2);
                $houseRent = number_format($grade->house_rent ?? 10000, 2);
                $transportAllowance = number_format($grade->transport_allowance ?? 5000, 2);
                $medicalAllowance = number_format($grade->medical_allowance ?? 3000, 2);
                $overtimeRate = number_format($grade->overtime_hourly_rate ?? 150, 2);
                $overtimeHours = number_format($grade->overtime_total_hours ?? 8, 2);
                $overtimeAmount = number_format(
                    ($grade->overtime_hourly_rate ?? 150) * ($grade->overtime_total_hours ?? 8),
                    2,
                );
                $totalAllowance = number_format($grade->total_allowance ?? 18000, 2);
                $totalDeduction = number_format($grade->total_deduction ?? 2000, 2);
                $grossSalary = number_format($salary->gross_salary ?? 69200, 2);
                $netSalary = number_format($salary->net_salary ?? 67200, 2);
                $paymentMethod = ucfirst($salary->payment_method ?? 'cash');
            @endphp

            <div id="printableSalary{{ $salary->id }}" class="modal-content p-4"
                style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #2c3e50;">


                <div class="modal fade" id="viewSalaryPaymentModal{{ $salary->id }}" tabindex="-1"
                    aria-labelledby="viewSalaryPaymentLabel{{ $salary->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content p-4"
                            style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; font-size: 14px; color: #2c3e50;">
                            <div class="modal-header border-0 pb-0">
                                <div class="d-flex justify-content-center w-100 align-items-center">

                                    <div class="text-end" style="font-size: 12px;">
                                        <div>Payslip For the Month</div>
                                        <div style="font-weight: 600; font-size: 20px;">
                                            {{ \Carbon\Carbon::parse($salary->month)->format('F Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3" style="border-color:#172275;" />

                            <div class="row">
                                <!-- Employee Summary Left -->
                                <div class="col-md-7">
                                    <h6 style="font-weight: 700; font-size: 13px;">EMPLOYEE SUMMARY</h6>
                                    <table class="table table-borderless" style="font-size: 13px; max-width: 400px;">
                                        <tbody>
                                            <tr>
                                                <td><strong>Staff Name</strong></td>
                                                <td>:</td>
                                                <td>{{ $salary->staff->name }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pay Period</strong></td>
                                                <td>:</td>
                                                <td>{{ \Carbon\Carbon::parse($salary->month)->format('F Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Pay Date</strong></td>
                                                <td>:</td>
                                                <td>{{ \Carbon\Carbon::parse($salary->created_at)->format('d/m/Y') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Net Pay Box Right -->
                                <div class="col-md-5">
                                    <div class="p-3 rounded"
                                        style="background-color: #dff6e4; border: 1px solid #c9e4ca; color: #1a7e1a;">
                                        <div style="font-weight: 600; font-size: 26px; line-height: 1;">
                                            {{ $netSalary }}
                                        </div>
                                        <div>Employee Net Pay</div>
                                        <hr />
                                        <div class="d-flex justify-content-between" style="font-size: 14px;">
                                            <div><strong>Paid Days</strong></div>
                                            <div>{{ $salary->paid_days ?? 22 }}</div>
                                        </div>
                                        <div class="d-flex justify-content-between" style="font-size: 14px;">
                                            <div><strong>LOP Days</strong></div>
                                            <div>{{ $salary->lop_days ?? 0 }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Earnings and Deductions Table -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <table class="table table-bordered" style="font-size: 14px;">
                                        <tbody>
                                            <tr>
                                                <td><strong>Month</strong></td>
                                                <td>{{ $salary->month }}</td>
                                                <td><strong>Staff Type</strong></td>
                                                <td>{{ $salary->staff->staff_type ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Basic Salary</strong></td>
                                                <td>{{ $basicSalary }}</td>
                                                <td><strong>House Rent</strong></td>
                                                <td>{{ $houseRent }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Transport Allowance</strong></td>
                                                <td>{{ $transportAllowance }}</td>
                                                <td><strong>Medical Allowance</strong></td>
                                                <td>{{ $medicalAllowance }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Overtime Hourly Rate</strong></td>
                                                <td>{{ $overtimeRate }}</td>
                                                <td><strong>Overtime Total Hours</strong></td>
                                                <td>{{ $overtimeHours }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Overtime Amount</strong></td>
                                                <td>{{ $overtimeAmount }}</td>
                                                <td><strong>Total Allowance</strong></td>
                                                <td>{{ $totalAllowance }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Deduction</strong></td>
                                                <td>{{ $totalDeduction }}</td>
                                                <td><strong>Gross Salary</strong></td>
                                                <td>{{ $grossSalary }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Net Salary</strong></td>
                                                <td>{{ $netSalary }}</td>
                                                <td><strong>Payment Method</strong></td>
                                                <td>{{ $paymentMethod }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row mt-4 align-items-center">
                                <div class="col-md-12 d-flex justify-content-end">
                                    <div
                                        style="background-color: #dff6e4; border: 1px solid #c9e4ca; font-weight: 600; font-size: 16px; padding: 12px 20px; min-width: 220px; text-align: center;">
                                        TOTAL NET PAYABLE<br>
                                        {{ $netSalary }}
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3" style="font-size: 11px; color: #999;">
                                -- This is a system generated payslip, hence the signature is not required. --
                            </div>

                            <div class="modal-footer border-0 pt-4">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                                <button type="button" class="btn btn-primary"
                                    onclick="printSalaryModal({{ $salary->id }})">Print</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>


    {{-- Print Script --}}
<script>
function printSalaryModal(salaryId) {
    const content = document.getElementById('printableSalary' + salaryId);
    if (!content) {
        alert('Unable to find payslip content.');
        return;
    }

    const printWindow = window.open('', '', 'height=800,width=800');
    printWindow.document.write('<html><head><title>Payslip Print</title>');

    // Bootstrap CSS CDN (agar aapka project Bootstrap use karta hai)
    printWindow.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">');

    // Custom styles to exactly replicate modal look
    printWindow.document.write(`
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                font-size: 14px;
                color: #2c3e50;
                padding: 20px;
            }
            hr {
                border-color: #172275;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            table, th, td {
                border: 1px solid #dee2e6;
            }
            th, td {
                padding: 8px;
                vertical-align: middle;
            }
            .modal-header, .modal-footer {
                border: none;
                padding: 0;
                margin-bottom: 10px;
            }
            .text-end {
                text-align: right;
            }
            .btn {
                display: none; /* hide buttons on print */
            }
        </style>
    `);

    printWindow.document.write('</head><body>');
    printWindow.document.write(content.innerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.focus();

    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 300);
}
</script>

    <!-- JavaScript for Dynamic Calculations -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const paymentMethod = document.getElementById('payment_method');
            const bankNameTd = document.getElementById('bank_name_td');
            const chequeNumberTd = document.getElementById('cheque_number_td');

            function toggleChequeFields() {
                if (paymentMethod.value === 'cheque') {
                    bankNameTd.style.display = 'table-cell';
                    chequeNumberTd.style.display = 'table-cell';
                } else {
                    bankNameTd.style.display = 'none';
                    chequeNumberTd.style.display = 'none';
                }
            }

            // Initialize visibility
            toggleChequeFields();

            // Add event listener for changes to payment method
            paymentMethod.addEventListener('change', toggleChequeFields);
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const staffTypeFilter = document.getElementById('staff_type_filter');
            const staffIdFilter = document.getElementById('staff_id_filter');

            staffTypeFilter.addEventListener('change', function() {
                const type = this.value;
                staffIdFilter.innerHTML = '<option value="">Loading...</option>';

                fetch(`/get-staff-by-type/${type}`)
                    .then(response => response.json())
                    .then(data => {
                        staffIdFilter.innerHTML = '<option value="">Select Staff</option>';
                        data.forEach(staff => {
                            const option = document.createElement('option');
                            option.value = staff.id;
                            option.text = staff.name;
                            staffIdFilter.appendChild(option);
                        });
                    })
                    .catch(() => {
                        staffIdFilter.innerHTML = '<option value="">Failed to load staff</option>';
                    });
            });

            // Auto-trigger fetch if a staff_id is already selected
            const preselectedStaffId = '{{ request('staff_id') }}';
            const preselectedStaffType = '{{ request('type') }}';

            if (preselectedStaffType && preselectedStaffId) {
                staffTypeFilter.value = preselectedStaffType;
                staffTypeFilter.dispatchEvent(new Event('change'));

                // Re-select correct staff after delay (optional fallback)
                setTimeout(() => {
                    staffIdFilter.value = preselectedStaffId;
                }, 1000);
            }
        });
    </script>

@endsection
