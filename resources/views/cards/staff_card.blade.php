@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Generate Staff Card</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <!-- Card Generator Form -->
        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('staff_cards.generate') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="search-input">
                                <label for="staff_type" class="text-gray-600 text-13">Select Staff Type:</label>
                                <select id="staff_type" class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                    <option value="">Select Type</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="accountant">Accountant</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="search-input mt-3">
                                <label for="staff_id" class="text-gray-600 text-13">Select Staff Member:</label>
                                <select name="staff_id" id="staff_id"
                                    class="form-control form-select h6 rounded-4 py-6 px-8" required>
                                    <option value="">Select Staff</option>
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
            <div id="generated-card"
                class="card mt-24 p-4 {{ $staff->staff_type === 'teacher' ? 'bg-light-blue' : 'bg-light-green' }}"
                style="max-width: 500px; margin: auto; border: 3px solid {{ $staff->staff_type === 'teacher' ? '#056575fb' : '#2e7d32' }};">
                <!-- Card Header with School Name -->
                <div class="d-flex justify-content-between align-items-center"
                    style="background-color: #056575fb; color: white; padding: 10px;">
                    <div>
                        <h4 class="mt-8 mb-3" style="font-weight: bold; text-align: center; color: white;">Windsor Park High
                            School</h4>
                    </div>
                    <div style="font-size: 12px;">
                        <p><strong>Address: </strong>{{ $staff->address }}</p> <!-- Display address here -->
                        <p><strong>Phone: </strong>{{ $staff->phone }}</p> <!-- Display phone number here -->
                    </div>
                </div>

                <!-- Profile Image -->
                <div class="row mt-3 align-items-center">
                    <div class="col-md-4 text-center">
                        <div
                            style="border: 5px solid #2e3192; padding: 5px; display: inline-block; clip-path: polygon(25% 6.7%, 75% 6.7%, 100% 50%, 75% 93.3%, 25% 93.3%, 0% 50%);">
                            @if ($card->image)
                                <img src="{{ asset('storage/' . $card->image) }}" width="130" height="130"
                                    style="object-fit: cover;" class="rounded">
                            @else
                                <img src="{{ asset('assets/images/logo/default-profile.png') }}" width="130"
                                    height="130" style="object-fit: cover;" class="rounded">
                            @endif


                        </div>
                    </div>

                    <!-- Staff Details -->
                    <div class="col-md-8">
                        <h3
                            style="background-color: #06aac0; color: white; font-weight: bold; font-size: 16px;  margin-top: 5px; padding: 1px 10px; border-radius: 30px; display: inline-block;">
                            Teacher Name: {{ strtoupper($staff->name) }}
                        </h3>

                        <p><strong>Teacher ID : </strong>{{ $card->staff_id }}</p>
                        <p><strong>Department : </strong>{{ $staff->teacher->subject_specialization ?? 'N/A' }}</p>
                        <p><strong>Blood Group : </strong>A+</p>
                        <p><strong>Birth Date: </strong>{{ \Carbon\Carbon::parse($staff->birthday)->format('d M, Y') }}</p>
                        <p><strong>Joining Date :
                            </strong>{{ \Carbon\Carbon::parse($staff->joining_date)->format('d M, Y') }}</p>
                    </div>
                </div>

                <!-- Card Footer with Principal Signature -->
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
        document.getElementById('staff_type').addEventListener('change', function() {
            let type = this.value;
            let staffDropdown = document.getElementById('staff_id');
            staffDropdown.innerHTML = '<option>Loading...</option>';

            fetch('{{ route('staff_cards.fetch_by_type') }}?staff_type=' + type)
                .then(res => res.json())
                .then(data => {
                    staffDropdown.innerHTML = '<option value="">Select Staff</option>';
                    data.forEach(staff => {
                        staffDropdown.innerHTML += `<option value="${staff.id}">${staff.name}</option>`;
                    });
                });
        });

        // Function to print the generated card with styles
        function printCard() {
            var printContent = document.getElementById('generated-card');
            var printWindow = window.open('', '', 'height=600,width=800');

            // Include styles for printing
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

            // Write the styles and content to the print window
            printWindow.document.write('<html><head><title>Print Card</title>' + styles + '</head><body>');
            printWindow.document.write(printContent.innerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
    </script>
@endsection
