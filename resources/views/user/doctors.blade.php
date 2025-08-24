<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="copyright" content="MACode ID, https://macodeid.com/">
  <title>Doctors</title>
  <link rel="stylesheet" href="../assets/css/maicons.css">
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/vendor/owl-carousel/css/owl.carousel.css">
  <link rel="stylesheet" href="../assets/vendor/animate/animate.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <style>
    .guest-info {
      background-color: #f8f9fa;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
    }
    .login-prompt {
      background-color: #e9f7fe;
      padding: 15px;
      border-left: 4px solid #3498db;
      margin-bottom: 20px;
    }
    .tab-content {
      padding: 20px 0;
    }
    .nav-tabs .nav-item {
      margin-bottom: -1px;
    }
    /* Custom style for button alignment */
    .button-row {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 20px;
    }
  </style>
</head>
<body>\
    
  <div class="back-to-top"></div>

  <x-user.header>
    <x-slot:action>doctors/search</x-slot:action>
    Search for doctors
  </x-user.header>

  <div class="page-banner overlay-dark bg-image" style="background-image: url(../assets/img/bg_image_1.jpg);">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="/">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Doctors</li>
          </ol>
        </nav>
        <h1 class="font-weight-normal">Our Doctors</h1>
      </div>
    </div>
  </div>

  <div class="page-section bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="row">
            @foreach ($doctors as $doctor)
              @if ($doctor->user->is_active==1)


            <div class="col-md-6 col-lg-4 py-3 wow zoomIn">
              <div class="card-doctor">
                <div class="header">
                  <img src="doctorimages/{{$doctor->user->profile_image}}" alt="">
                </div>
                <div class="body">
                  <p class="text-xl mb-0">{{$doctor->user->first_name}} {{$doctor->user->last_name}}</p>
                  <span class="text-sm text-grey">{{$doctor->speciality}}</span>
                </div>
              </div>
            </div>
              @endif
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="page-section" id="appointment">
    <div class="container">
      <h1 class="text-center wow fadeInUp">Make an Appointment</h1>

      @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      @auth
        @if(Auth::user()->user_type != 3)
        <div class="login-prompt">
          <p class="mb-0">You are logged in as a Doctor. If you want to make an appointment as a patient, please logout and create a patient account.</p>
        </div>
        @endif
      @endauth

      <!-- Tabs for patient/guest selection -->
      <ul class="nav nav-tabs justify-content-center" id="appointmentTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="patient-tab" data-bs-toggle="tab" data-bs-target="#patient" type="button" role="tab" aria-controls="patient" aria-selected="true">
            @auth
             @if ( Auth::user()->user_type != 3)
            Login as Patient
            @else

             I'm a Patient
             @endif
             @else Login as Patient
             @endauth
          </button>
        </li>

      </ul>

      <div class="tab-content" id="appointmentTabsContent">
        <!-- Patient Tab -->
        <div class="tab-pane fade show active" id="patient" role="tabpanel" aria-labelledby="patient-tab">
          @auth
            @if(Auth::user()->user_type == 3)
              <!-- Logged in as patient -->
              <form class="main-form mt-3" action="/appointment" method="POST">
                @csrf
                <input type="hidden" name="user_type" value="patient">
                <div class="row">
                  <div class="col-12 col-sm-6 py-2 wow fadeInLeft">
                    <input type="text" class="form-control" value="{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}" disabled>
                    <small class="form-text text-muted">Your account name</small>
                  </div>
                  <div class="col-12 col-sm-6 py-2 wow fadeInRight">
                    <input type="text" class="form-control" value="{{ Auth::user()->email }}" disabled>
                    <small class="form-text text-muted">Your account email</small>
                  </div>
                  <div class="col-12 col-sm-6 py-2 wow fadeInLeft" data-wow-delay="300ms">
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date') }}" required>
                    @error('date')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-12 col-sm-6 py-2 wow fadeInRight" data-wow-delay="300ms">
                    <select name="doctor" id="doctor" class="custom-select @error('doctor') is-invalid @enderror" required>
                      <option value="">Select Doctor</option>
                      @foreach ($doctors as $doctor)
                     @if ($doctor->user->id != Auth::id() && $doctor->user->is_active==1)
                          <option value="{{ $doctor->id }}" {{ old('doctor') == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->user->first_name }} {{ $doctor->user->last_name }} ({{ $doctor->speciality }})
                          </option>
                        @endif
                      @endforeach
                    </select>
                    @error('doctor')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
                    <input type="text" class="form-control @error('phoneNumber') is-invalid @enderror" name="phoneNumber"
                           value="{{ old('phoneNumber', Auth::user()->phone) }}" placeholder="Phone number" required>
                    @error('phoneNumber')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                  <div class="col-12 py-2 wow fadeInUp" data-wow-delay="300ms">
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                              rows="6" placeholder="Enter message">{{ old('message') }}</textarea>
                    @error('message')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3 wow zoomIn">Submit Request</button>
              </form>
            @else
              <!-- Not a patient user -->

                <!-- Not a patient user -->
          <div class="text-center py-4">
            <p>You need a patient account to make an appointment.</p>
            <div class="button-row">
              <a href="/register" class="btn btn-primary">Create Patient Account</a>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-primary">Logout</button>
              </form>
            </div>
          </div>
            @endif
          @else
            <!-- Not logged in -->
            <div class="text-center py-4">
              <p>Please login with your patient account to make an appointment.</p>
              <div class="mt-3">
                <a href="/login" class="btn btn-primary">Login as Patient</a>
                <a href="/register" class="btn btn-outline-primary ml-2">Register as Patient</a>
              </div>
            </div>
          @endauth
        </div>


      </div>
    </div>
  </div>

  <div class="page-section banner-home bg-image" style="background-image: url(../assets/img/banner-pattern.svg);">
    <div class="container py-5 py-lg-0">
      <div class="row align-items-center">
        <div class="col-lg-4 wow zoomIn">
          <div class="img-banner d-none d-lg-block">
            <img src="../assets/img/mobile_app.png" alt="">
          </div>
        </div>
        <div class="col-lg-8 wow fadeInRight">
          <h1 class="font-weight-normal mb-3">Get easy access of all features using One Health Application</h1>
          <a href="#"><img src="../assets/img/google_play.svg" alt=""></a>
          <a href="#" class="ml-2"><img src="../assets/img/app_store.svg" alt=""></a>
        </div>
      </div>
    </div>
  </div>

  <x-user.footer></x-user.footer>

  <script src="../assets/js/jquery-3.5.1.min.js"></script>
  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>
  <script src="../assets/vendor/wow/wow.min.js"></script>
  <script src="../assets/js/theme.js"></script>

  <script>
    // Activate tab if there was validation error
    @if(old('user_type') == 'guest')
      document.addEventListener('DOMContentLoaded', function() {
        const guestTab = new bootstrap.Tab(document.getElementById('guest-tab'));
        guestTab.show();
      });
    @endif
  </script>
</body>
</html>
