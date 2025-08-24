@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Doctors</h2>
        <a href="doctors/create" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Add Doctor
        </a>
    </div>
  <div class="my-5">
        <div class="card mt-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Speciality</th>
                                <th>Phone</th>
                                <th>Room</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($doctors as $doctor)
                                <tr>
                                    <td>{{ $doctor->user->first_name }} {{ $doctor->user->last_name }}</td>
                                    <td>{{ $doctor->speciality }}</td>
                                    <td>{{ $doctor->user->phone_number }}</td>
                                    <td>{{ $doctor->room }}</td>
                                    <td>
                                        <span class="badge bg-{{ $doctor->user->is_active==1 ? 'success' : 'danger' }}">
                                            {{ $doctor->user->is_active==1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                        <td>
                              <div class="btn-group" role="group">
                            <a href="/editDoctor/{{$doctor->id}}" class="btn btn-sm btn-warning me-2">Edit</a>
                            <form action="{{ route('users.toggle-status', $doctor->user_id) }}" method="POST" class="d-inline me-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-{{ $doctor->user->is_active==1 ? 'secondary' : 'success' }}">
                                    {{ $doctor->user->is_active==1 ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete doctor?')">Delete</button>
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
