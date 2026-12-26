
@extends('layouts.layout2')

@section('title','ថែមទិន្នន័យគ្រូ',)

@section('content')

<div class="container-fluid py-5">
    <div class="row justify-content-center mx-0">

        <div class="col-12 col-md-8 col-lg-7">

            <div class="card shadow border-0 rounded-4 w-100">

                <!-- Header -->
                <div class="card-header bg-primary text-white p-4 rounded-top-4">
                    <h3 class="mb-0 text-center">
                        ថែមទិន្នន័យគ្រូ
                    </h3>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <form action="{{ route('teachers.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Full Name
                            </label>
                            <input type="text"
                                   name="full_name"
                                   class="form-control form-control-lg"
                                   placeholder="Enter Full Name"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Gender
                            </label>
                            <select name="gender" class="form-select form-select-lg">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Telephone
                            </label>
                            <input type="text"
                                   name="tel"
                                   class="form-control form-control-lg"
                                   placeholder="Enter Telephone"
                                   required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                Save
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
