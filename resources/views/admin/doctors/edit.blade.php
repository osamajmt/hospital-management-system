
@extends('layouts.admin')
@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Doctor</h2>
        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <a href="/doctors" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Doctors
        </a>
    </div>

    <form method="POST" action="{{ route('doctors.update', $doctor) }}" enctype="multipart/form-data">
    @csrf
    @method('put')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <!-- Personal Information -->
                    <div class="col-md-6">
                        <h5 class="mb-3 border-bottom pb-2">Personal Information</h5>
                        <div class="mb-3">
                        <label class="form-label">Current Profile Image </label>
                        <img src="{{ asset('doctorimages/' . $doctor->user->profile_image) }}"
                               style="margin: 20px 20px 20px 60px;"
                             width="150" height="150" class="rounded-circle" alt="Default">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Add new Profile Image</label>
                           <input type="file" class="form-control" name="profile_image" accept="image/*">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name *</label>
                                <input type="text" value="{{ $doctor->user->first_name }}" class="form-control" name="first_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name *</label>
                                <input type="text" value="{{ $doctor->user->last_name }}" class="form-control" name="last_name" required>
                            </div>
                        </div>
                    </div>

                    <!-- Professional Information -->
                    <div class="col-md-6">
                        <h5 class="mb-3 border-bottom pb-2">Professional Information</h5>

                        <div class="mb-3">
                            <label class="form-label">Specialty</label>
                            <select class="form-select" name="speciality">
                                <option value="">Select Specialty</option>
                                <option value="{{$doctor->speciality}}" selected>{{$doctor->speciality}}</option>
                               @if ($doctor->speciality!="Cardiology")
                                <option value="Cardiology">Cardiology</option>
                               @endif
                               @if ($doctor->speciality!="Dermatology")
                                <option value="Dermatology">Dermatology</option>
                               @endif
                               @if ($doctor->speciality!="Neurology")
                                <option value="Neurology">Neurology</option>
                               @endif
                               @if ($doctor->speciality!="Pediatrics")
                                <option value="Pediatrics">Pediatrics</option>
                               @endif
                               @if ($doctor->speciality!="Orthopedics")
                                <option value="Orthopedics">Orthopedics</option>
                               @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Room Number</label>
                            <input type="text" value="{{ $doctor->room }}" class="form-control" name="room">
                        </div>


                    </div>
                </div>
            </div>

            <div class="card-footer bg-light d-flex justify-content-end">
                <button type="submit" class="btn btn-success">update Doctor</button>
            </div>
        </div>
    </form>
</div>
@endsection
