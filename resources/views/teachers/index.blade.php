
@extends('layouts.layout2')
@section('title','Teacher List')
@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">
                <i class="bi bi-people-fill"></i> Teacher Management
            </h3>
            <p class="text-muted mb-0">Manage your teacher information</p>
        </div>

        <a href="{{ route('teachers.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Add Teacher
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Table Card --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-table me-2 text-primary"></i>
                Teacher List
            </h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle mb-0">

                    <thead class="table-primary">
                        <tr>
                            <th class="text-center">ID</th>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>Telephone</th>
                            <th class="text-center" width="220">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr>
                            <td class="text-center fw-semibold">
                                {{ $teacher->id }}
                            </td>

                            <td class="fw-semibold">
                                {{ $teacher->full_name }}
                            </td>

                            <td>
                                <span class="badge bg-info text-dark px-3 py-2">
                                    {{ $teacher->gender }}
                                </span>
                            </td>

                            <td>
                                <i class="bi bi-telephone text-primary me-1"></i>
                                {{ $teacher->tel }}
                            </td>

                            <td class="text-center">

                                <a href="{{ route('teachers.show', $teacher->id) }}"
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>

                                <a href="{{ route('teachers.edit', $teacher->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                {{-- DELETE--}}
                                <form action="{{ route('teachers.destroy', $teacher->id) }}"
                                      method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-delete" type="button">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
            {{-- Pagination --}}
                <div class="d-flex justify-content-end mt-3">
                     {{ $teachers->links('pagination::bootstrap-5') }}
                </div>
        </div>

    </div>

</div>

@endsection
