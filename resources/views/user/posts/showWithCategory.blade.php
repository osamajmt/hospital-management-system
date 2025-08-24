<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <base href="/public">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <meta name="copyright" content="MACode ID, https://macodeid.com/">

  <title>Category posts</title>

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

  <div class="page-banner overlay-dark bg-image" style="background-image: url(../assets/img/bg_image_1.jpg);">
    <div class="banner-section">
      <div class="container text-center wow fadeInUp">
        <nav aria-label="Breadcrumb">
          <ol class="breadcrumb breadcrumb-dark bg-transparent justify-content-center py-0 mb-2">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Blog</li>
          </ol>
        </nav>
        <h1 class="font-weight-normal">News</h1>
      </div>
    </div>
  </div>

  <div class="page-section">
    <div class="container">
      <div class="row">

        <div class="col-lg-8">
        <div class="row">
        @foreach ($posts as $post )
        @if ($post->category_id==$category['id'])
            <div class="col-sm-6 py-3">
            <div class="card-blog">
                <div class="header">

                <a href="/posts/{{$post->id}}" class="post-thumb">
                    <img src="postimages/{{$post->image}}" alt="">
                </a>
                </div>
                <div class="body">
                <h5 class="post-title"><a href="/posts/{{$post->id}}">{{$post->title}}</a></h5>
                <div class="site-info">
                    <div class="avatar mr-2">
                    <div class="avatar-img">
                        <img src="doctorimages/{{ $post->doctor_profile->user->profile_image }}" alt="">
                    </div>
                    <span>{{$post->doctor_profile->user->first_name}} {{$post->doctor_profile->user->last_name}}</span>
                    </div>
                    <span class="mai-time"></span> {{ $post->date }}
                </div>
                </div>
            </div>
            </div>
            @endif
            @endforeach

            <div class="col-12 my-5">
              <nav aria-label="Page Navigation">
                <ul class="pagination justify-content-center">
                  <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                  </li>
                  <li class="page-item active" aria-current="page">
                    <a class="page-link" href="#">1 <span class="sr-only">(current)</span></a>
                  </li>
                  <li class="page-item">
                    <a class="page-link" href="#">2</a>
                  </li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                  </li>
                </ul>
              </nav>
            </div>
          </div> <!-- .row -->

        </div>

        <div class="col-lg-4">


        <div class="sidebar-block">
              <h3 class="sidebar-title">Recent Blog</h3>
              @foreach ($latestPosts as $latestPost )


              <div class="blog-item">
                <a class="post-thumb" href="">
                  <img src="postimages/{{$latestPost->image}}" alt="">
                </a>
                <div class="content">
                  <h5 class="post-title"><a href="#">{{$latestPost->title}}</a></h5>
                  <div class="meta">
                    <a href="#"><span class="mai-calendar"></span> {{$latestPost->date}}</a>
                    <a href="#"><span class="mai-person"></span> {{$latestPost->publisher}}</a>

                  </div>
                </div>
              </div>

              @endforeach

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
