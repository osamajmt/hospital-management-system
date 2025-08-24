<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointments </title>

  <link rel="stylesheet" href="{{ asset('assets/css/maicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/owl-carousel/css/owl.carousel.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/animate/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">
  <style>
    .status-completed {
    background-color: rgba(0, 217, 165, 0.15);
    color: #00D9A5;
}

.status-missed {
    background-color: rgba(128, 128, 128, 0.15);
    color: #808080;
}
    .appointment-container {
      padding: 70px 0;
      background-color: #f8f9fa;
    }

    .appointment-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(154, 159, 151, 0.2);
      margin-bottom: 20px;
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .appointment-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(154, 159, 151, 0.3);
    }

    .appointment-header {
      padding: 20px;
      border-bottom: 1px solid #E8EEE4;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .appointment-status {
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 600;
    }

    .status-pending {
      background-color: rgba(238, 216, 24, 0.15);
      color: #EED818;
    }

    .status-confirmed {
      background-color: rgba(150, 201, 61, 0.15);
      color: #96C93D;
    }

    .status-cancelled {
      background-color: rgba(255, 73, 67, 0.15);
      color: #FF4943;
    }

    .appointment-body {
      padding: 20px;
    }

    .appointment-details {
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }

    .appointment-details .icon {
      font-size: 24px;
      color: #00D9A5;
      min-width: 40px;
    }

    .appointment-actions {
      padding: 15px 20px;
      border-top: 1px solid #E8EEE4;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .empty-appointments {
      text-align: center;
      padding: 50px 20px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(154, 159, 151, 0.2);
    }

    .empty-appointments i {
      font-size: 5rem;
      color: #E1EBE8;
      margin-bottom: 20px;
    }

    .user-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #E8EEE4;
    }

    .appointment-title {
      color: #343531;
      margin-bottom: 5px;
    }

    .appointment-meta {
      color: #6E807A;
      font-size: 14px;
    }

    .action-buttons {
      display: flex;
      gap: 10px;
    }

    @media (max-width: 768px) {
      .action-buttons {
        flex-direction: column;
        width: 100%;
      }

      .action-buttons .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <!-- Back to top button -->
  <div class="back-to-top"></div>

  <x-user.header>
    <x-slot:action>appointments/search</x-slot:action>
    Search for appointments
  </x-user.header>

  <div class="page-hero bg-image overlay-dark" style="background-image: url(https://source.unsplash.com/1600x900/?medical,clinic); height: 300px;">
    <div class="hero-section">
      <div class="container text-center wow zoomIn">
        <h1 class="display-4 text-white">Appointments</h1>
        <span class="subhead text-white">Manage your medical appointments</span>
      </div>

    </div>
  </div>

  <div class="appointment-container">
    <div class="container">
      <?php use Illuminate\Support\Facades\Auth ?>

      <div class="row">
        <div class="col-lg-8 mx-auto">
          @if(Auth::user()->user_type == '2')
            <h2 class="mb-4">My Appointments</h2>
            <div class="mb-4">
              <div class="btn-group" role="group">
                <a href="?status=all" class="btn btn-outline-primary {{ !request('status') || request('status') == 'all' ? 'active' : '' }}">All</a>
                <a href="?status=upcoming" class="btn btn-outline-primary {{ request('status') == 'upcoming' ? 'active' : '' }}">Upcoming</a>
                <a href="?status=completed" class="btn btn-outline-primary {{ request('status') == 'completed' ? 'active' : '' }}">Completed</a>
                <a href="?status=canceled" class="btn btn-outline-primary {{ request('status') == 'canceled' ? 'active' : '' }}">Canceled</a>
              </div>
            </div>
          @else
            <h2 class="mb-4">Patient Appointments</h2>
            <div class="mb-4">
              <div class="btn-group" role="group">
                <a href="?status=all" class="btn btn-outline-primary {{ !request('status') || request('status') == 'all' ? 'active' : '' }}">All</a>
                <a href="?status=upcoming" class="btn btn-outline-primary {{ request('status') == 'upcoming' ? 'active' : '' }}">Upcoming</a>
                <a href="?status=completed" class="btn btn-outline-primary {{ request('status') == 'completed' ? 'active' : '' }}">Completed</a>
                <a href="?status=canceled" class="btn btn-outline-primary {{ request('status') == 'canceled' ? 'active' : '' }}">Canceled</a>
              </div>
            </div>
          @endif

          @if ($appointments->count() == 0)
            <div class="empty-appointments">
              <i class="mai mai-calendar-remove"></i>
              <h3>No Appointments Found</h3>
              <p class="text-muted">No appointments match your current filter selection.</p>
              <a href="/doctors" class="btn btn-primary mt-3">Schedule New Appointment</a>
            </div>
          @else
            @foreach ($appointments as $appoint)
              <div class="appointment-card">
                <div class="appointment-header">
                  <div class="d-flex align-items-center">
                    @if(Auth::user()->user_type == '3')
                      <img src="doctorimages/{{$appoint->doctor_profile->user->profile_image}}" class="user-avatar me-3">
                      <div>
                        <h4 class="appointment-title mb-0">Dr. {{ $appoint->doctor_profile->user->first_name }} {{ $appoint->doctor_profile->user->last_name }}</h4>
                        <div class="appointment-meta">{{ $appoint->doctor_profile->speciality }}</div>
                      </div>
                    @else
                      <img src="userimages/{{$appoint->patient_profile->user->profile_image}}" class="user-avatar me-3">
                      <div>
                        <h4 class="appointment-title mb-0">{{ $appoint->patient_profile->user->first_name }} {{ $appoint->patient_profile->user->last_name }}</h4>
                        <div class="appointment-meta">Patient</div>
                      </div>
                    @endif
                  </div>

                  <div class="appointment-status
                  @if($appoint->status == 'In progress') status-pending
                  @elseif($appoint->status == 'approved') status-confirmed
                  @elseif($appoint->status == 'completed') status-completed
                  @else status-cancelled @endif">
                  {{ $appoint->status }}
              </div>
                </div>

                <div class="appointment-body">
                  <div class="appointment-details">
                    <div class="icon">
                      <span class="mai mai-calendar"></span>
                    </div>
                    <div>
                      <div class="appointment-title">{{ date('l, F j, Y', strtotime($appoint->date)) }}</div>
                      <div class="appointment-meta">10:30 AM - 11:00 AM</div>
                    </div>
                  </div>

                  @if($appoint->message)
                    <div class="appointment-details">
                      <div class="icon">
                        <span class="mai mai-chatbubbles"></span>
                      </div>
                      <div>
                        <div class="appointment-title">Notes</div>
                        <div class="appointment-meta">{{ $appoint->message }}</div>
                      </div>
                    </div>
                  @endif
                </div>

                <div class="appointment-actions">
                  @if(Auth::user()->user_type == '3') <!-- Patient view -->
                    @if ($appoint->status == "In progress")
                      <form method="POST" action="appointments/{{$appoint->id}}/cancel" class="mb-0">
                        @csrf
                        @method('put')
                        <button type="submit" class="btn btn-outline-danger">Cancel Appointment</button>
                      </form>
                    @endif
                    @if($appoint->status === 'approved' && now()->diffInDays($appoint->date) < 24)
                      <form method="POST" action="appointments/{{$appoint->id}}/cancel" class="mb-0">
                        @csrf
                        @method('put')
                        <button type="submit" class="btn btn-outline-danger">Cancel Appointment</button>
                      </form>
                    @endif
                   @elseif(Auth::user()->user_type == '2') <!-- Doctor view -->
                    <div class="action-buttons">
                      @if ($appoint->status == "In progress")
                        <form method="POST" action="appointments/{{$appoint->id}}/confirm" class="mb-0">
                          @csrf
                          @method('patch')
                          <button type="submit" class="btn btn-success">Confirm</button>
                        </form>
                        <form method="POST" action="appointments/{{$appoint->id}}/decline" class="mb-0">
                          @csrf
                          @method('patch')
                          <button type="submit" class="btn btn-outline-danger">Decline</button>
                        </form>
                      @elseif ($appoint->status=="approved")
                        <form method="POST" action="appointments/{{ $appoint->id}}/complete">
                              @csrf
                              @method('put')
                              <button type="submit" class="btn btn-success">Mark as Complete</button>
                          </form>
                           <form method="POST" action="appointments/{{$appoint->id}}/decline" class="mb-0">
                        @csrf
                        @method('put')
                        <button type="submit" class="btn btn-outline-danger">decline Appointment</button>
                      </form>
                      @else
                        <span class="text-muted">Action completed</span>
                      @endif
                    </div>
                  @endif
                </div>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </div>
  </div>

  <x-user.footer></x-user.footer>

  <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/owl-carousel/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/wow/wow.min.js') }}"></script>
  <script src="{{ asset('assets/js/theme.js') }}"></script>

  <script>
    // Simple confirmation for cancellation
    document.addEventListener('DOMContentLoaded', function() {
      const cancelButtons = document.querySelectorAll('.btn-outline-danger');
      cancelButtons.forEach(button => {
        button.addEventListener('click', function(e) {
          if (!confirm('Are you sure you want to cancel this appointment?')) {
            e.preventDefault();
          }
        });
      });
    });
  </script>
</body>
</html>
