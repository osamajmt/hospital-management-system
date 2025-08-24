
@extends('layouts.admin')

@section('content')
<div class="container mt-4">
     <!-- Latest Appointments -->
    <div class="my-5">
        <div class="d-flex justify-content-between align-items-center">
            <h4>Recent Appointments</h4>
            <a href="/appointments" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Doctor</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($appointments as $appointment)
                                <tr>
                                    <td>{{ $appointment->id }}</td>
                                    <td>{{ $appointment->patient_profile->user->first_name }} {{ $appointment->patient_profile->user->last_name }}</td>
                                    <td>{{ $appointment->doctor_profile->user->first_name }} {{ $appointment->doctor_profile->user->last_name }}</td>
                                    <td>{{ $appointment->date }} {{ $appointment->time ?? '' }}</td>
                                    <td>
                                        <span class="badge bg-{{
                                            $appointment->status == 'approved' ? 'success' :
                                            ($appointment->status == 'canceled' ? 'danger' :
                                            ($appointment->status == 'Pending' ? 'warning' :
                                            ($appointment->status == 'completed' ? 'primary' : 'secondary')))
                                        }}">
                                            {{ $appointment->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No appointments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
