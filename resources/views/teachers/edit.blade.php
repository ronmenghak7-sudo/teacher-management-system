
@extends('layouts.layout2')

@section('title', 'Edit Teacher')

@section('content')

<div class="container-fluid py-5">
    <div class="row justify-content-center mx-0">

        <div class="col-12 col-md-8 col-lg-7">

            <div class="card shadow border-0 rounded-4">

                <!-- Header -->
                <div class="card-header bg-warning text-dark p-4 rounded-top-4">
                    <h3 class="mb-0 text-center">
                        Edit Teacher
                    </h3>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <form action="{{ route('teachers.update', $teacher->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Full Name
                            </label>

                            <input type="text"
                                   name="full_name"
                                   class="form-control form-control-lg"
                                   value="{{ $teacher->full_name }}"
                                   placeholder="Enter Full Name"
                                   required>
                        </div>

                        <!-- Gender -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Gender
                            </label>

                            <select name="gender"
                                    class="form-select form-select-lg">

                                <option value="Male"
                                    {{ $teacher->gender == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ $teacher->gender == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                            </select>
                        </div>

                        <!-- Tel -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Telephone
                            </label>

                            <input type="text"
                                   name="tel"
                                   class="form-control form-control-lg"
                                   value="{{ $teacher->tel }}"
                                   placeholder="Enter Telephone"
                                   required>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-warning btn-lg px-4">
                                Update
                            </button>

                            <a href="{{ route('teachers.index') }}"
                               class="btn btn-secondary btn-lg px-4">
                                Back
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
