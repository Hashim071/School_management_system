@extends('layouts.accountant_layout')

@section('content')
<div class="dashboard-body">
    <div class="breadcrumb mb-24">
        <ul class="flex-align gap-4">
            <li><a href="{{ route('accountants.dashboard') }}" class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
            <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
            <li><span class="text-main-600 fw-normal text-15">Discounts</span></li>
        </ul>
    </div>

    <div class="card mt-24">
        <div class="card-body">
            <form action="{{ route('accountants.accounts.discount.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Discount Type</label>
                    <select name="discount_type" class="form-control form-select" required>
                        <option value="">-- Select Type --</option>
                        <option value="Flat">Flat</option>
                        <option value="Percentage">Percentage</option>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label>Amount</label>
                    <input type="number" name="amount" step="0.01" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-main rounded-pill py-9 w-100">Add Discount</button>
            </form>
        </div>
    </div>

    <div class="card mt-24">
        <div class="card-body">
            <h4>Existing Discounts</h4>
            <table class="table mt-4">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($discounts as $discount)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $discount->title }}</td>
                        <td>{{ $discount->discount_type }}</td>
                        <td>{{ number_format($discount->amount, 2) }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <!-- Edit Button -->
                                <button type="button"
                                    class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                    data-bs-toggle="modal" data-bs-target="#editDiscountModal{{ $discount->id }}">
                                    Edit
                                </button>

                                <!-- Delete Button -->
                                <button type="button"
                                    class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                    data-bs-toggle="modal" data-bs-target="#deleteDiscountModal{{ $discount->id }}">
                                    Delete
                                </button>
                            </div>
                        </td>

                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editDiscountModal{{ $discount->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('accountants.accounts.discount.update', $discount->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Discount</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" name="title" class="form-control mb-3" value="{{ $discount->title }}" required>
                                        <select name="discount_type" class="form-control mb-3" required>
                                            <option value="Flat" {{ $discount->discount_type == 'Flat' ? 'selected' : '' }}>Flat</option>
                                            <option value="Percentage" {{ $discount->discount_type == 'Percentage' ? 'selected' : '' }}>Percentage</option>
                                        </select>
                                        <input type="number" name="amount" class="form-control" value="{{ $discount->amount }}" step="0.01" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-main">Update</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteDiscountModal{{ $discount->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('accountants.accounts.discount.destroy', $discount->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Delete Discount</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong>{{ $discount->title }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
