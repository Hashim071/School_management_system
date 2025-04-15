@extends('layouts.admin_layout')

@section('content')
    <div class="dashboard-body">
        <!-- Breadcrumb Start -->
        <div class="breadcrumb mb-24">
            <ul class="flex-align gap-4">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                <li><span class="text-main-600 fw-normal text-15">Fee Types</span></li>
            </ul>
        </div>
        <!-- Breadcrumb End -->

        <div class="card mt-24">
            <div class="card-body">
                <form action="{{ route('fee_types.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="text-gray-600 text-13">Select Fee Type:</label>
                        <select name="name" class="form-control form-select h6 rounded-4 mb-0 py-6 px-8" required>
                            <option value="">-- Select Fee Type --</option>
                            <option value="Hostel Fee">Hostel Fee</option>
                            <option value="Tuition Fee">Tuition Fee</option>
                            <option value="Transport Fee">Transport Fee</option>
                            <option value="Admission Fee">Admission Fee</option>
                        </select>
                    </div>

                    <div class="form-group mb-3" id="amount-group" style="display: none;">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>


                    <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Add Fee Type</button>
                </form>
            </div>
        </div>

        <!-- List of Fee Types -->
        <div class="card mt-24">
            <div class="card-body">
                <h4>Existing Fee Types</h4>
                <table class="table mt-4">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($feeTypes as $type)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $type->name }}</td>

                                <td>{{ number_format($type->amount, 2) }}</td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <!-- Edit Button -->
                                        <button type="button"
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#editFeeTypeModal{{ $type->id }}">
                                            Edit
                                        </button>

                                        <!-- Delete Button -->
                                        <button type="button"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#deleteFeeTypeModal{{ $type->id }}">
                                            Delete
                                        </button>
                                    </div>
                                </td>

                                <!-- Edit Fee Type Modal -->
                                <div class="modal fade" id="editFeeTypeModal{{ $type->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('fee_types.update', $type->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Fee Type</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="name{{ $type->id }}" class="form-label">Fee
                                                            Type</label>
                                                        <input type="text" name="name" class="form-control"
                                                            id="name{{ $type->id }}" value="{{ $type->name }}"
                                                            required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="amount{{ $type->id }}"
                                                            class="form-label">Amount</label>
                                                        <input type="number" name="amount" class="form-control"
                                                            id="amount{{ $type->id }}" value="{{ $type->amount }}"
                                                            required>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-main">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                @foreach ($feeTypes as $type)
                                    <!-- Edit Modal Already Added Above (skip if already done) -->

                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteFeeTypeModal{{ $type->id }}" tabindex="-1"
                                        aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content border-0 rounded-3">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Delete Fee Type</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('fee_types.destroy', $type->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <div class="modal-body">
                                                        <p class="mb-0">Are you sure you want to delete
                                                            <strong class="text-danger">{{ $type->name }}</strong>?
                                                        </p>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            Cancel
                                                        </button>
                                                        <button type="submit" class="btn btn-danger">
                                                            Yes, Delete
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach


                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const feeTypeSelect = document.querySelector('select[name="name"]');
                const amountGroup = document.getElementById('amount-group');

                feeTypeSelect.addEventListener('change', function() {
                    if (this.value) {
                        amountGroup.style.display = 'block';
                    } else {
                        amountGroup.style.display = 'none';
                    }
                });
            });
        </script>
    @endpush
@endsection
