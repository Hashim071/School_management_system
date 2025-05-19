@extends('layouts.accountant_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('accountants.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Salary Payment</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Staff Selection Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('accountants.payroll.salary_payment.index') }}" method="GET"
                    class="search-input-form">
                    <div class="row mb-3">
                        <!-- Staff Type Dropdown -->
                        <div class="col-md-6">
                            <div class="search-input">
                                <label for="staff_type" class="text-gray-600 text-13">Select Staff Type:</label>
                                <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" id="staff_type_filter" required>
                                    <option value="">Select Type</option>
                                    <option value="teacher" {{ request()->get('type') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                    <option value="accountant" {{ request()->get('type') == 'accountant' ? 'selected' : '' }}>Accountant</option>
                                </select>
                            </div>
                        </div>

                        <!-- Staff Member Dropdown -->
                        <div class="col-md-6">
                            <div class="search-input">
                                <label for="staff_id" class="text-gray-600 text-13">Select Staff:</label>
                                <select class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" name="staff_id" id="staff_id_filter" required>
                                    <option value="">Select Staff</option>
                                    <!-- Staff options will be dynamically updated based on the staff type -->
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
            <form action="{{ route('accountants.payroll.salary_payment.store') }}" method="POST" id="salary_form">
                @csrf
                <div class="card mt-24">
                    <div class="card-body">
                        <table class="table mt-4">
                            <thead>
                                <tr>
                                    <th>Staff Type</th>
                                    <th>Salary Type</th>
                                    <th>Basic Salary</th>
                                    <th>House Rent</th>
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
                                    <th>Transport Allowance</th>
                                    <th>Medical Allowance</th>
                                    <th>Over Time Hourly Rate</th>
                                    <th>Over Time Total Hour</th>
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
                                    <th>Total Allowance</th>
                                    <th>Total Deduction</th>
                                    <th>Gross Salary</th>
                                    <th>Net Salary</th>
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
                                    <th>Month</th>
                                    <th>Payment Method</th>
                                    <th>Bank Name</th>
                                    <th>Cheque Number</th>
                                </tr>
                                <tr>
                                    <td><input type="text" name="month" class="form-control" value="January" required>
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
    </div>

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
                staffIdFilter.innerHTML = '<option value="">Loading...</option>'; // Show loading state

                // Fetch staff data based on selected type
                fetch(`/get-staff-by-type/${type}`)
                    .then(response => response.json())
                    .then(data => {
                        // Clear the dropdown and add new options
                        staffIdFilter.innerHTML = '<option value="">Select Staff</option>';
                        data.forEach(staff => {
                            const option = document.createElement('option');
                            option.value = staff.id;
                            option.text = staff.name;
                            staffIdFilter.appendChild(option);
                        });
                    })
                    .catch(error => {
                        staffIdFilter.innerHTML = '<option value="">Failed to load staff</option>';
                        console.error('Error fetching staff data:', error);
                    });
            });

            // Auto-trigger fetch if a staff_id is already selected (to retain the selected staff)
            const preselectedStaffId = '{{ request('staff_id') }}';
            const preselectedStaffType = '{{ request('type') }}';

            if (preselectedStaffType && preselectedStaffId) {
                staffTypeFilter.value = preselectedStaffType;
                staffTypeFilter.dispatchEvent(new Event('change')); // Manually trigger 'change' event

                // Re-select correct staff after a short delay (optional fallback)
                setTimeout(() => {
                    staffIdFilter.value = preselectedStaffId;
                }, 1000);
            }
        });
    </script>
@endsection
