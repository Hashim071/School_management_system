@extends('layouts.teacher_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('teachers.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">All Students</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <div class="position-relative text-gray-500 flex-align gap-4 text-13">
                    {{-- <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                        data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        Admit New Student
                    </button> --}}
                </div>
            </div>
        </div>


        <div class="container mt-4">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card overflow-hidden">
                <div class="card-body p-0 overflow-x-auto">
                    <table id="studentTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Image</th>
                                <th class="h6 text-gray-300">Name</th>
                                <th class="h6 text-gray-300">Guardian</th>
                                <th class="h6 text-gray-300">Class</th>
                                <th class="h6 text-gray-300">Section</th>
                                <th class="h6 text-gray-300">Roll No</th>
                                <th class="h6 text-gray-300">Birthday</th>
                                <th class="h6 text-gray-300">Gender</th>
                                <th class="h6 text-gray-300">Phone</th>
                                <th class="h6 text-gray-300">Email</th>
                                <th class="h6 text-gray-300">Address</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($students as $student)
                                <tr>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->id }}</span></td>
                                    <td>
                                        @if ($student->image)
                                            <img src="{{ asset('storage/' . $student->image) }}" alt="Student Image"
                                                style="height: 60px; width: 60px; object-fit: cover;"
                                                class="rounded-circle">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->name }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->guardian }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $student->manageClass->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $student->manageSection->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->roll_no }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ \Carbon\Carbon::parse($student->birthday)->format('Y-m-d') }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->gender }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->phone_number }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->email }}</span></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $student->address }}</span></td>
                                    <td>

                                        <button type="button"
                                            class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white"
                                            data-bs-toggle="modal" data-bs-target="#viewStudentModal{{ $student->id }}">
                                            View
                                        </button>
                                    </td>
                                </tr>

                                <!-- View Modal -->
                                <div class="modal fade" id="viewStudentModal{{ $student->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Student Profile</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Name:</strong> {{ $student->name }}</p>
                                                <p><strong>Guardian:</strong> {{ $student->guardian }}</p>
                                                <p><strong>Class:</strong> {{ $student->manageClass->name ?? 'N/A' }}</p>
                                                <p><strong>Section:</strong> {{ $student->manageSection->name ?? 'N/A' }}
                                                </p>
                                                <p><strong>Roll No:</strong> {{ $student->roll_no }}</p>
                                                <p><strong>Birthday:</strong> {{ $student->birthday }}</p>
                                                <p><strong>Gender:</strong> {{ $student->gender }}</p>
                                                <p><strong>Phone:</strong> {{ $student->phone_number }}</p>
                                                <p><strong>Email:</strong> {{ $student->email }}</p>
                                                <p><strong>Address:</strong> {{ $student->address }}</p>
                                                @if ($student->image)
                                                    <p><strong>Image:</strong><br>
                                                        <img src="{{ asset('storage/' . $student->image) }}"
                                                            class="img-thumbnail" style="height: 100px;">
                                                    </p>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <span>Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }}
                        entries</span>
                    {{ $students->links() }}
                </div>
            </div>
        </div>

        <!-- Preview Image Script -->
        <script>
            function previewStudentImage(event) {
                const reader = new FileReader();
                reader.onload = function() {
                    const output = document.getElementById('previewImage');
                    output.src = reader.result;
                };
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>


    </div>
@endsection
