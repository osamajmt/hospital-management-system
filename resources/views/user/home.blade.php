@extends('layouts.app')

@section('title', 'Home')

@section('content')

@if (session()->has('message'))
  <div class="alert alert-success">
    <button type="button" class="close" data-dismiss="alert"> X </button>
    {{ session('message') }}
  </div>
@endif

<div class="page-hero bg-image overlay-dark" style="background-image: url('{{ asset('assets/img/bg_image_1.jpg') }}');">
  <div class="hero-section">
    <div class="container text-center wow zoomIn">
      <span class="subhead">Let's make your life happier</span>
      <h1 class="display-4">Healthy Living</h1>
      <a href="#appointment" class="btn btn-primary">Let's Consult</a>
    </div>
  </div>
</div>



  <div class="bg-light">
    <div class="page-section py-3 mt-md-n5 custom-index">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-4 py-3 py-md-0">
            <div class="card-service wow fadeInUp">
              <div class="circle-shape bg-secondary text-white">
                <span class="mai-chatbubbles-outline"></span>
              </div>
              <p><span>Chat</span> with a doctors</p>
            </div>
          </div>
          <div class="col-md-4 py-3 py-md-0">
            <div class="card-service wow fadeInUp">
              <div class="circle-shape bg-primary text-white">
                <span class="mai-shield-checkmark"></span>
              </div>
              <p><span>One</span>-Health Protection</p>
            </div>
          </div>
          <div class="col-md-4 py-3 py-md-0">
            <div class="card-service wow fadeInUp">
              <div class="circle-shape bg-accent text-white">
                <span class="mai-basket"></span>
              </div>
              <p><span>One</span>-Health Pharmacy</p>
            </div>
          </div>
        </div>
      </div>
    </div>

  {{-- Welcome Section --}}
  <div class="page-section pb-0">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 py-3 wow fadeInUp">
          <h1>Welcome to Your Health <br> Center</h1>
          <p class="text-grey mb-4">
            Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor invidunt ut labore.
          </p>
          <a href="/about" class="btn btn-primary">Learn More</a>
        </div>
        <div class="col-lg-6 wow fadeInRight" data-wow-delay="400ms">
          <div class="img-place custom-img-1">
            <img src="{{ asset('assets/img/bg-doctor.png') }}" alt="Doctor">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



<div class="page-section" >
    <div class="container">
      <h1 class="text-center mb-5 wow fadeInUp">Our Doctors</h1>

      <div class="owl-carousel wow fadeInUp" id="doctorSlideshow">
        <?php $count=1 ?>
        @foreach ($doctors as $doctor )


         @if ($doctor->user->is_active==1 && $count<=6)
        <div class="item">
          <div class="card-doctor">
            <div class="header">
              <img src="doctorimages/{{$doctor->user->profile_image}}" alt="">
              <div class="meta">
                <a href="#"><span class="mai-call"></span></a>
                <a href="#"><span class="mai-logo-whatsapp"></span></a>
              </div>
            </div>
            <div class="body">
             <p class="text-xl mb-0">{{$doctor->user->first_name}} {{$doctor->user->last_name}}</p>
              <span class="text-sm text-grey">{{$doctor->speciality}}</span>
            </div>
          </div>
        </div>
        <?php $count=$count+1 ?>
        @endif
        @endforeach
      </div>
    </div>
  </div>


<div class="page-section bg-light">
  <div class="container">
    <h1 class="text-center wow fadeInUp">Latest News</h1>
    <div class="row mt-5">
      @foreach ($posts->take(3) as $post)
        <div class="col-lg-4 py-2 wow zoomIn">
          <div class="card-blog">
            <div class="header">
              <div class="post-category">
                <a href="/posts/category/{{ $post->id }}">{{ $post->category->name }}</a>
              </div>
              <a href="/posts/{{ $post->id }}" class="post-thumb">
                <img src="postimages/{{$post->image}}" alt="">
              </a>
            </div>
            <div class="body">
              <h5 class="post-title"><a href="/posts/{{ $post->id }}">{{ $post->title }}</a></h5>
              <div class="site-info">
                <div class="avatar mr-2">
                  <div class="avatar-img">
                    <img src="{{ asset('assets/img/person/person_1.jpg') }}" alt="Author image">
                  </div>
                  <span>{{ $post->publisher }}</span>
                </div>
                <span class="mai-time"></span> 1 week ago
              </div>
            </div>
          </div>
        </div>
      @endforeach

      <div class="col-12 text-center mt-4 wow zoomIn">
        <a href="/posts" class="btn btn-primary">Read More</a>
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
                    <input type="text" name="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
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
                           value="{{ old('phoneNumber', Auth::user()->phone_number) }}" placeholder="Phone number" required>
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


<div class="page-section banner-home bg-image" style="background-image: url('{{ asset('assets/img/banner-pattern.svg') }}');">
  <div class="container py-5 py-lg-0">
    <div class="row align-items-center">
      <div class="col-lg-4 wow zoomIn d-none d-lg-block">
        <img src="{{ asset('assets/img/mobile_app.png') }}" alt="Mobile App" class="img-banner">
      </div>
      <div class="col-lg-8 wow fadeInRight">
        <h1 class="font-weight-normal mb-3">Get easy access of all features using One Health Application</h1>
        <a href="#"><img src="{{ asset('assets/img/google_play.svg') }}" alt="Google Play"></a>
        <a href="#" class="ml-2"><img src="{{ asset('assets/img/app_store.svg') }}" alt="App Store"></a>
      </div>
    </div>
  </div>
</div>

@endsection
