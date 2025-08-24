
@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="my-5">
        <div class="d-flex justify-content-between align-items-center">
            <h4>patients</h4>
            <a href="/patients" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>email</th>
                                <th>Phone Number</th>
                                <th>Blood Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($patients as $patient)
                                <tr>
                                    <td>{{ $patient->user->first_name }} {{ $patient->user->last_name }}</td>
                                    <td>{{ $patient->user->email }}</td>
                                    <td>{{ $patient->user->phone_number }}</td>
                                    <td>{{ $patient->blood_type }}</td>
                                    <td>
                                        <span class="badge bg-{{ $patient->user->is_active==1 ? 'success' : 'danger' }}">
                                            {{ $patient->user->is_active==1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="btn-group" role="group">

                                        <form action="{{ route('users.toggle-status', $patient->user_id) }}" method="POST" class="d-inline me-2">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-{{ $patient->user->is_active==1 ? 'secondary' : 'success' }}">
                                                {{ $patient->user->is_active==1 ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </div>
                        </td>
                                </tr>
                            @endforeach
                        </tbody>


                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
