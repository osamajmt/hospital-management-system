<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <meta name="copyright" content="MACode ID, https://macodeid.com/">

  <title>show post</title>

  <link rel="stylesheet" href="../assets/css/maicons.css">

  <link rel="stylesheet" href="../assets/css/bootstrap.css">

  <link rel="stylesheet" href="../assets/vendor/owl-carousel/css/owl.carousel.css">

  <link rel="stylesheet" href="../assets/vendor/animate/animate.css">

  <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body>

  <!-- Back to top button -->
  <div class="back-to-top"></div>
  <x-user.header>
    <x-slot:action>posts/search</x-slot:action>
    Search for news
   </x-user.header>

  <div class="page-section pt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
          <nav aria-label="Breadcrumb">
            <ol class="breadcrumb bg-transparent py-0 mb-5">
              <li class="breadcrumb-item"><a href="/homw">Home</a></li>
              <li class="breadcrumb-item"><a href="/posts">News</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{$post->title}}</li>
            </ol>
          </nav>
        </div>
      </div> <!-- .row -->

      <div class="row">
        <div class="col-lg-8">
          <article class="blog-details">
            <div class="post-thumb">
              <img src="../postimages/{{$post->image}}" alt="">
            </div>
            <div class="post-meta">
              <div class="post-author">
                <span class="text-grey">By Dr. </span> <a href="#">{{$post->doctor_profile->user->first_name}} {{$post->doctor_profile->user->last_name}}</a>
              </div>
              <span class="divider">|</span>
              <div class="post-date">
                <a href="#">{{$post->date}}</a>
              </div>
            </div>
            <h2 class="post-title h1">{{$post->title}}</h2>
            <div class="post-content">
                <p> {{$post->body}}</p>
              </div>
            <div class="post-categorys">
                @foreach ($categories as $category)
              <a href="/category/{{$category->id}}" class="category-link">{{$category['name']}}</a>
              @endforeach
            </div>
          </article>
          </div>

          <div class="col-lg-4">
          <div class="sidebar">

            <div class="sidebar-block">
              <h3 class="sidebar-title">Recent News</h3>
              @foreach ($latestPosts as $latestPost )


              <div class="blog-item">
                <a class="post-thumb" href="">
                  <img src="../postimages/{{$latestPost->image}}" alt="">
                </a>
                <div class="content">
                  <h5 class="post-title"><a href="/posts/{{ $latestPost->id }}">{{$latestPost->title}}</a></h5>
                  <div class="meta">
                    <a href="#"><span class="mai-calendar"></span> {{$latestPost->date}}</a>
                    <a href="#"><span class="mai-person"></span>Dr. {{$latestPost->doctor_profile->user->first_name}} {{$latestPost->doctor_profile->user->last_name}}</a>

                  </div>
                </div>
              </div>

              @endforeach

            </div>



          </div>
        </div>
      </div> <!-- .row -->
    </div> <!-- .container -->
  </div> <!-- .page-section -->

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
      </div> <!-- .row -->
    </div> <!-- .container -->
  </div> <!-- .banner-home -->

  <x-user.footer>
   </x-user.footer>
  <script src="../assets/js/jquery-3.5.1.min.js"></script>

  <script src="../assets/js/bootstrap.bundle.min.js"></script>

  <script src="../assets/vendor/owl-carousel/js/owl.carousel.min.js"></script>

  <script src="../assets/vendor/wow/wow.min.js"></script>

  <script src="../assets/js/theme.js"></script>

</body>
</html>
