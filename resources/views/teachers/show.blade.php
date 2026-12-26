
@extends('layouts.layout2')

@section('title', 'Teacher Details')

@section('content')

<div class="container-fluid py-5">
    <div class="row justify-content-center mx-0">

        <div class="col-12 col-md-8 col-lg-7">

            <div class="card shadow border-0 rounded-4">

                <!-- Header -->
                <div class="card-header bg-success text-white p-4 rounded-top-4">
                    <h3 class="mb-0 text-center">
                        Teacher Details
                    </h3>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <div class="row mb-3">
                        <div class="col-4 fw-bold text-secondary">
                            ID
                        </div>
                        <div class="col-8">
                            <span class="badge bg-primary fs-6">
                                {{ $teacher->id }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-4 fw-bold text-secondary">
                            Full Name
                        </div>
                        <div class="col-8">
                            {{ $teacher->full_name }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-4 fw-bold text-secondary">
                            Gender
                        </div>
                        <div class="col-8">
                            @if($teacher->gender == 'Male')
                                <span class="badge bg-info text-dark fs-6">
                                    Male
                                </span>
                            @else
                                <span class="badge bg-danger fs-6">
                                    Female
                                </span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-4 fw-bold text-secondary">
                            Telephone
                        </div>
                        <div class="col-8">
                            {{ $teacher->tel }}
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('teachers.index') }}"
                           class="btn btn-secondary btn-lg px-4">
                            Back
                        </a>

                        <a href="{{ route('teachers.edit', $teacher->id) }}"
                           class="btn btn-warning btn-lg px-4">
                            Edit Teacher
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
