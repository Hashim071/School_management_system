@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        @if ($errors->has('error'))
            <div class="alert alert-danger">
                {{ $errors->first('error') }}
            </div>
        @endif

        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Fee Collection</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Fee Collection Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('fee_collection.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Class:</label>
                            <select name="class_id" id="classSelect" class="form-control form-select h6 rounded-4 py-6 px-8"
                                required>
                                <option value="">Select Class</option>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Select Student:</label>
                            <select name="student_id" id="studentSelect"
                                class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                <option value="">Select Student</option>
                            </select>
                        </div>

                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Fee Type:</label><br>
                            @foreach ($feeTypes as $type)
                                <label class="me-4">
                                    <input type="checkbox" class="fee-type-checkbox" name="fee_type[]"
                                        value="{{ $type->name }}" data-amount="{{ $type->amount }}">
                                    {{ $type->name }}
                                </label>
                            @endforeach
                        </div>
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Fee Amount:</label>
                            <input type="number" id="fee_amount" name="fee_amount" readonly
                                class="form-control h6 rounded-4 py-6 px-8">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Month:</label>
                            <input type="month" name="month" class="form-control h6 rounded-4 py-6 px-8" required>
                        </div>
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Discount:</label>
                            <select name="discount" class="form-control form-select h6 rounded-4 py-6 px-8">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="discount-options" style="display: none;">
                        <div class="col-md-12">
                            <label class="text-gray-600 text-13">Select Discount Type:</label>
                            <select name="discount_id" id="discount_id"
                                class="form-control form-select h6 rounded-4 py-6 px-8">
                                <option value="">Select Discount</option>
                                @foreach ($discounts as $discount)
                                    <option value="{{ $discount->id }}" data-type="{{ $discount->discount_type }}"
                                        data-amount="{{ $discount->amount }}">
                                        {{ $discount->title }} ({{ $discount->discount_type }} - {{ $discount->amount }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Status:</label>
                            <select name="status" class="form-control form-select h6 rounded-4 py-6 px-8">
                                <option value="">Select Method</option>
                                <option value="Paid">Paid</option>
                                <option value="Unpaid">Unpaid</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="payment-method-container" style="display: none;">
                            <label class="text-gray-600 text-13">Payment Method:</label>
                            <select name="payment_method" id="payment_method"
                                class="form-control form-select h6 rounded-4 py-6 px-8">
                                <option value="">Select Method</option>
                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="bank-details" style="display: none;">
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13">Bank Name:</label>
                            <input type="text" name="bank_name" class="form-control h6 rounded-4 py-6 px-8">
                        </div>
                        <div class="col-md-6">
                            <label class="text-gray-600 text-13 mt-2">Cheque Number:</label>
                            <input type="text" name="cheque_number" class="form-control h6 rounded-4 py-6 px-8">
                        </div>
                    </div>

                    <div class="search-input mt-3">
                        <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Submit</button>
                    </div>
                </form>
            </div>
        </div>


    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#classSelect').change(function() {
                    var classId = $(this).val();

                    if (classId) {
                        $.ajax({
                            url: '{{ url('/admin/get-students-by-class') }}/' + classId,
                            type: 'GET',
                            dataType: 'json',
                            success: function(data) {
                                var studentSelect = $('#studentSelect');
                                studentSelect.empty();
                                studentSelect.append('<option value="">Select Student</option>');

                                if (data.length > 0) {
                                    $.each(data, function(key, student) {
                                        studentSelect.append('<option value="' + student
                                            .id + '">' + student.name + '</option>');
                                    });
                                } else {
                                    studentSelect.append(
                                        '<option value="">No students found</option>');
                                }
                            },
                            error: function() {
                                alert('Failed to fetch students.');
                            }
                        });
                    } else {
                        $('#studentSelect').empty().append('<option value="">Select Student</option>');
                    }
                });
            });
        </script>


        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const checkboxes = document.querySelectorAll('.fee-type-checkbox');
                const feeAmountInput = document.getElementById('fee_amount');

                function updateFeeAmount() {
                    let total = 0;
                    checkboxes.forEach(cb => {
                        if (cb.checked) {
                            total += parseFloat(cb.dataset.amount);
                        }
                    });
                    feeAmountInput.value = total;
                }

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', updateFeeAmount);
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const discountSelect = document.querySelector('select[name="discount"]');
                const discountOptions = document.getElementById('discount-options');
                const discountDropdown = document.getElementById('discount_id');
                const feeAmountInput = document.getElementById('fee_amount');

                discountSelect.addEventListener('change', function() {
                    if (this.value === 'Yes') {
                        discountOptions.style.display = 'block';
                    } else {
                        discountOptions.style.display = 'none';
                        discountDropdown.value = '';
                    }
                });

                discountDropdown.addEventListener('change', function() {
                    const selected = this.options[this.selectedIndex];
                    const type = selected.getAttribute('data-type');
                    const amount = parseFloat(selected.getAttribute('data-amount')) || 0;
                    let original = parseFloat(feeAmountInput.value) || 0;

                    if (type === 'Flat') {
                        feeAmountInput.value = (original - amount).toFixed(2);
                    } else if (type === 'Percentage') {
                        feeAmountInput.value = (original - (original * (amount / 100))).toFixed(2);
                    }
                });
            });
        </script>


        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const checkboxes = document.querySelectorAll('.fee-type-checkbox');
                const feeAmountInput = document.getElementById('fee_amount');

                function updateFeeAmount() {
                    let total = 0;
                    checkboxes.forEach(cb => {
                        if (cb.checked) {
                            total += parseFloat(cb.dataset.amount);
                        }
                    });
                    feeAmountInput.value = total;
                }

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', updateFeeAmount);
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const statusSelect = document.querySelector('select[name="status"]');
                const paymentMethodContainer = document.getElementById('payment-method-container');
                const bankDetails = document.getElementById('bank-details');
                const paymentMethodSelect = document.getElementById('payment_method');

                statusSelect.addEventListener('change', function() {
                    if (this.value === 'Paid') {
                        paymentMethodContainer.style.display = 'block';
                    } else {
                        paymentMethodContainer.style.display = 'none';
                        bankDetails.style.display = 'none';
                    }
                });

                paymentMethodSelect.addEventListener('change', function() {
                    if (this.value === 'Cheque') {
                        bankDetails.style.display = 'block';
                    } else {
                        bankDetails.style.display = 'none';
                    }
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const classSelect = document.querySelector('select[name="class_id"]');
                const studentSelect = document.querySelector('select[name="student_id"]');

                classSelect.addEventListener('change', function() {
                    const classId = this.value;

                    if (classId) {
                        fetch(`/get-students-by-class/${classId}`)
                            .then(response => response.json())
                            .then(data => {
                                studentSelect.innerHTML = `<option value="">Select Student</option>`;
                                data.forEach(student => {
                                    const option = document.createElement('option');
                                    option.value = student.id;
                                    option.textContent = student.name;
                                    studentSelect.appendChild(option);
                                });
                            });
                    } else {
                        studentSelect.innerHTML = `<option value="">Select Student</option>`;
                    }
                });
            });
        </script>
    @endpush


    {{-- Receipt Modal Script --}}
    @if (session('show_invoice') && session('invoice_data'))
        <script>
            window.onload = () => {
                const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
                modal.show();
            }
        </script>

        <!-- Receipt Modal -->
        <div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg" style="background-color: #f9f9fc;">
                    <div class="modal-body p-4" style="max-height: 90vh; min-height: 60vh; overflow-y: auto;">
                        @php
                            $invoice = session('invoice_data');
                            $student = \App\Models\AdmitStudent::with('manageSection')->find($invoice['student_id']);
                            $class = \App\Models\ManageClass::find($invoice['class_id']);
                            $types = $invoice['fee_type'] ?? [];
                            $feeTypeModels = \App\Models\FeeType::whereIn('name', $types)->get()->keyBy('name');
                            $gross = 0;
                            $discount = 0;
                            $isDiscount = isset($invoice['discount']) && $invoice['discount'] === 'Yes';
                        @endphp

                        @if ($invoice['status'] === 'Paid')
                            <div class="alert alert-success text-center rounded-pill fw-semibold py-2">
                                ✅ Payment Received Successfully!
                            </div>
                        @else
                            <div class="alert alert-warning text-center rounded-pill fw-semibold py-2">
                                ⚠️ Fee Recorded as Unpaid. Please follow up!
                            </div>
                        @endif

                        <!-- Header -->
                        <div class="text-center mb-3">
                            <img src="{{ asset('your-logo.png') }}" height="45" alt="Logo">
                            <h5 class="fw-bold text-primary mt-2 mb-1">Inspire School</h5>
                            <p class="text-muted mb-1">10433 Wolverine Way, Bellevue, CA</p>
                            <p class="text-muted">📞 03007737314 | 📧 info@gmsms.com</p>
                        </div>

                        <hr class="my-3">

                        <!-- Student & Invoice Info -->
                        <div class="row mb-3 g-2">
                            <div class="col-6">
                                <div class="bg-white p-3 rounded shadow-sm small">
                                    <h6 class="text-white fw-bold mb-2" style="background-color: #4d6985;">Student Info
                                    </h6>
                                    <p class="mb-1"><strong>Name:</strong> {{ $student->name }}</p>
                                    <p class="mb-1"><strong>Guardian:</strong> {{ $student->guardian }}</p>
                                    <p class="mb-1"><strong>Class:</strong> {{ $student->manageClass->name ?? 'N/A' }},
                                        Section: {{ $student->manageSection->name ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Roll #:</strong> {{ $student->roll_no }}</p>
                                    <p class="mb-1"><strong>Phone:</strong> {{ $student->phone_number }}</p>
                                    <p><strong>Email:</strong> {{ $student->email }}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-white p-3 rounded shadow-sm small">
                                    <h6 style="background-color: #4d6985;" class="text-white fw-bold mb-2">Invoice Details
                                    </h6>
                                    <p class="mb-1"><strong>Invoice #:</strong> INV{{ rand(10000, 99999) }}</p>
                                    <p class="mb-1"><strong>Status:</strong>
                                        <span
                                            class="badge {{ $invoice['status'] === 'Paid' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $invoice['status'] }}
                                        </span>
                                    </p>
                                    <p class="mb-1"><strong>Month:</strong> {{ $invoice['month'] }}</p>
                                    <p><strong>Date:</strong> {{ $invoice['paid_date'] }}</p>
                                    <p><strong>Address:</strong> {{ $student->address }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Fee Table -->
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered align-middle text-center mb-0">
                                <thead>
                                    <tr>
                                        <th style="background-color: #4d6985; color: white;">#</th>
                                        <th style="background-color: #4d6985; color: white;">Type</th>
                                        <th style="background-color: #4d6985; color: white;">Gross</th>
                                        <th style="background-color: #4d6985; color: white;">Discount</th>
                                        <th style="background-color: #4d6985; color: white;">Net</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($types as $index => $type)
                                        @php
                                            $amount = $feeTypeModels[$type]->amount ?? 0;
                                            $thisDiscount = $isDiscount ? $amount * 0.25 : 0;
                                            $net = $amount - $thisDiscount;
                                            $gross += $amount;
                                            $discount += $thisDiscount;
                                        @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><span class="badge bg-light text-dark border">{{ $type }}</span>
                                            </td>
                                            <td class="text-danger">Rs{{ number_format($amount, 0) }}</td>
                                            <td class="text-success">Rs{{ number_format($thisDiscount, 0) }}</td>
                                            <td class="fw-bold">Rs{{ number_format($net, 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Totals -->
                        <div class="row g-2">
                            <div class="col-6">
                                <h6 class="fw-bold text-secondary">Payment Method</h6>
                                <div class="d-flex align-items-center gap-3 fs-5 text-muted">
                                    <i class="fab fa-cc-visa"></i>
                                    <i class="fab fa-cc-mastercard"></i>
                                    <i class="fab fa-cc-paypal"></i>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-6">
                                    <div class="bg-white p-2 rounded shadow-sm small text-start">
                                        <strong>Subtotal:</strong><br>
                                        <span>Rs{{ number_format($gross, 0) }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-white p-2 rounded shadow-sm small text-start">
                                        <strong class="text-danger">Discount:</strong><br>
                                        <span class="text-danger">Rs{{ number_format($discount, 0) }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-white p-2 rounded shadow-sm small text-start">
                                        <strong>Paid:</strong><br>
                                        <span>
                                            @if ($invoice['status'] === 'Paid')
                                                Rs{{ number_format($gross - $discount, 0) }}
                                            @else
                                                Rs0
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-white p-2 rounded shadow-sm small text-start">
                                        <strong class="text-danger">Due:</strong><br>
                                        <span class="text-danger">
                                            @if ($invoice['status'] === 'Paid')
                                                Rs0
                                            @else
                                                Rs{{ number_format($gross - $discount, 0) }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Print -->
                        <div class="text-end mt-3">
                            <button class="btn btn-sm btn-outline-primary d-print-none" onclick="window.print()">
                                🖨️ Print Invoice
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Print Styles -->
        <style>
            @media print {
                body * {
                    visibility: hidden !important;
                }

                #invoiceModal,
                #invoiceModal * {
                    visibility: visible !important;
                }

                #invoiceModal {
                    position: absolute !important;
                    top: 0;
                    left: 0;
                    width: 100% !important;
                    z-index: 9999;
                    padding: 0;
                    margin: 0;
                }
            }
        </style>
    @endif

    <!-- Fee Collection List -->
    <div class="card mt-32">
        <div class="card-body">
            <h4 class="mb-4">Recent Fee Collections</h4>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">#</th>
                            <th class="h6 text-gray-300">Student</th>
                            <th class="h6 text-gray-300">Class</th>
                            <th class="h6 text-gray-300">Month</th>
                            <th class="h6 text-gray-300">Types</th>
                            <th class="h6 text-gray-300">Status</th>
                            <th class="h6 text-gray-300">Amount</th>
                            <th class="h6 text-gray-300">Discount</th>
                            <th class="h6 text-gray-300">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($collections as $collection)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $loop->iteration }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $collection->student->name ?? 'N/A' }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $collection->class->name ?? 'N/A' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $collection->month }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">
                                        @foreach ($collection->fee_type as $type)
                                            <span class="badge bg-light text-dark border">{{ $type }}</span>
                                        @endforeach
                                    </span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">
                                        <span
                                            class="badge {{ $collection->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ $collection->status }}
                                        </span>
                                    </span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">Rs{{ number_format($collection->fee_amount, 0) }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $collection->discount }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $collection->created_at->format('d M, Y') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">No collections yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


@endsection
