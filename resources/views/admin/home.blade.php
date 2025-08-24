@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Admin Dashboard</h2>
        <div>
            <span class="me-2">{{ now()->format('l, F j, Y') }}</span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row my-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Total Appointments</span>
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $appointmentsCount }}</h5>
                    <p class="card-text small">Last 30 days: {{ $recentAppointmentsCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Pending Appointments</span>
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $pendingAppointmentsCount}}</h5>
                    <p class="card-text small">Require attention</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Total Doctors</span>
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $doctorsCount }}</h5>
                    <p class="card-text small">Active: {{ $activeDoctorsCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Total Patients</span>
                    <i class="bi bi-people"></i>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $patientsCount }}</h5>
                    <p class="card-text small">Registered today: {{ $newPatientsCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row my-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="/doctors/create" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Add Doctor
                        </a>
                        <a href="/post" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Create Post
                        </a>
                        <a href="/appointments" class="btn btn-info">
                            <i class="bi bi-calendar-check"></i> view Appointments
                        </a>
                        <a href="/patients" class="btn btn-warning">
                            <i class="bi bi-people"></i> View Patients
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Doctors Section -->
    <div class="my-5">
        <div class="d-flex justify-content-between align-items-center">
            <h4>Doctors</h4>
            <a href="/doctors" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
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

    <!-- Patient Section -->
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

    <!-- Latest News / Posts -->
    <div class="my-5">
        <div class="d-flex justify-content-between align-items-center">
            <h4>Latest News</h4>
            <a href="/posts" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card mt-3">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Doctor</th>
                                <th>Posted At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($posts as $post)
                                <tr>
                                    <td>{{ Str::limit($post->title, 40) }}</td>
                                    <td><span class="badge bg-secondary">{{ $post->category->name ?? 'Uncategorized' }}</span></td>
                                    <td>{{ $post->doctor_profile->user->first_name ?? 'N/A' }} {{ $post->doctor_profile->user->last_name ?? 'N/A' }}</td>
                                    <td>{{ $post->created_at->format('M d, Y') }}</td>
                                    <td>
                                         <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                   @csrf @method('DELETE')
                                   <button class="btn btn-sm btn-danger" onclick="return confirm('Delete post?')">Delete</button>
                            </form>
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

<!-- Appointment Detail Modal -->
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Appointment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this <span id="entityType"></span>: <strong id="entityName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Confirm delete function
function confirmDelete(type, name, element) {
    const form = element.closest('form');
    document.getElementById('entityType').textContent = type;
    document.getElementById('entityName').textContent = name;
    document.getElementById('deleteForm').action = form.action;

    const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    modal.show();
}

// Load appointment details via AJAX
document.getElementById('appointmentModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const appointmentId = button.getAttribute('data-id');
    const modal = this;

    fetch(`/admin/appointments/${appointmentId}/details`)
        .then(response => response.json())
        .then(data => {
            modal.querySelector('.modal-body').innerHTML = `
                <div class="mb-3">
                    <strong>Patient:</strong> ${data.patient_name}
                </div>
                <div class="mb-3">
                    <strong>Doctor:</strong> ${data.doctor_name}
                </div>
                <div class="mb-3">
                    <strong>Date & Time:</strong> ${data.date} ${data.time || ''}
                </div>
                <div class="mb-3">
                    <strong>Status:</strong> <span class="badge bg-${data.status_class}">${data.status}</span>
                </div>
                <div class="mb-3">
                    <strong>Notes:</strong> ${data.message || 'No notes provided.'}
                </div>
            `;
        })
        .catch(error => {
            modal.querySelector('.modal-body').innerHTML = '<p>Error loading appointment details.</p>';
        });
});
</script>
@endsection
