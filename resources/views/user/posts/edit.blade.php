<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Edit post</title>

  <link rel="stylesheet" href="{{ asset('assets/css/maicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/owl-carousel/css/owl.carousel.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/animate/animate.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">

  <style>

    .editor-container {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(154, 159, 151, 0.2);
    }

    .post-form-header {
      background-image: linear-gradient(to right, #00D9A5, #2d6cc0);
      color: white;
      padding: 30px 0;
      margin-bottom: 40px;
    }

    .form-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      overflow: hidden;
      margin-bottom: 40px;
    }

    .form-section {
      padding: 30px;
      border-bottom: 1px solid #E8EEE4;
    }

    .form-section:last-child {
      border-bottom: none;
    }

    .form-label {
      font-weight: 600;
      color: #2D3B38;
      margin-bottom: 8px;
      display: block;
    }

    .preview-image {
      max-height: 200px;
      width: auto;
      display: block;
      margin: 15px auto;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .category-selector {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 15px;
    }

    .category-option {
      padding: 8px 15px;
      background: #E1EBE8;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.2s ease;
      font-size: 14px;
    }

    .category-option:hover, .category-option.active {
      background: #00D9A5;
      color: white;
    }

    .editor-toolbar {
      background: #F5F9F6;
      padding: 12px 20px;
      border-bottom: 1px solid #E8EEE4;
    }

    .editor-content {
      min-height: 300px;
      padding: 20px;
      outline: none;
    }

    .character-count {
      text-align: right;
      font-size: 14px;
      color: #6E807A;
      margin-top: 10px;
    }

    .form-buttons {
      display: flex;
      gap: 15px;
      justify-content: flex-end;
      padding-top: 20px;
    }

    @media (max-width: 768px) {
      .form-buttons {
        flex-direction: column;
      }

      .form-buttons .btn {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <!-- Back to top button -->
  <div class="back-to-top"></div>

   <x-user.header>
    <x-slot:action>posts/search</x-slot:action>
    Search for news
   </x-user.header>


  <div class="post-form-header">
    <div class="container text-center">
      <h1 class="mb-3">Edit a New Health Post</h1>
      <p class="subhead">Share your knowledge and insights with our community</p>
    </div>
  </div>

  <div class="page-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="form-card">
            <form method="POST" action="/posts/{{ $post->id }}" enctype="multipart/form-data">
              @csrf
                @method('patch')
              <div class="form-section wow fadeInUp">
                <label for="title" class="form-label">Post Title *</label>
                <input type="text" value="{{ $post->title }}" name="title" id="title" class="form-control" placeholder="Enter a compelling title for your post">
                <div class="text-sm text-muted mt-1">Keep it concise but descriptive (60-100 characters)</div>
              </div>


            <div class="form-section wow fadeInUp">
                <label for="category" class="form-label">Post Category *</label>
              <select name="category" id="category" class="custom-select">
                    @foreach ($categories as $category)
                    @if ($post->category_id=$category['id'])
                    <option value="{{$category['name']}}" selected>{{$category['name']}}</option>
                    @else
                    <option value="{{$category['name']}}">{{$category['name']}}</option>
                    @endif
                    @endforeach
                </select>
              </div>


              <div class="form-section wow fadeInUp" data-wow-delay="200ms">
                <label class="form-label">Featured Image</label>
                <div class="custom-file">
                  <input type="file" value="postimages/{{ $post->image }}" name="image" class="custom-file-input" id="image">
                  <label class="custom-file-label" for="image">Choose image</label>
                </div>
                <div class="text-sm text-muted mt-1">Recommended size: 1200x630 pixels</div>
                <div id="image-preview" class="mt-3 text-center" style="display:none;">
                  <img src="" class="preview-image" alt="Preview">
                </div>
              </div>

              <div class="form-section wow fadeInUp" data-wow-delay="300ms">
                <label class="form-label">Post Content *</label>
                <div class="editor-container">
                  <div class="editor-toolbar">
                    <button type="button" class="btn btn-sm btn-light" data-command="bold"><span class="mai-text-bold"></span></button>
                    <button type="button" class="btn btn-sm btn-light" data-command="italic"><span class="mai-text-italic"></span></button>
                    <button type="button" class="btn btn-sm btn-light" data-command="insertUnorderedList"><span class="mai-list"></span></button>
                    <button type="button" class="btn btn-sm btn-light" data-command="insertOrderedList"><span class="mai-list-numbered"></span></button>
                    <button type="button" class="btn btn-sm btn-light" data-command="createLink"><span class="mai-link"></span></button>
                  </div>
                  <div class="editor-content" id="body" contenteditable="true" placeholder="Write your post content here..."></div>
                  <textarea name="body" id="body-textarea" style="display:none;">{{ $post->body }}</textarea>
                </div>
              </div>

              <div class="form-section">
                <div class="form-buttons">
                  <button type="submit" class="btn btn-primary">Update Post</button>
                </div>
              </div>
            </form>
          </div>

          <div class="card border-0 shadow-sm mb-4 wow fadeInUp">
            <div class="card-body">
              <h5 class="card-title text-primary">Writing Tips</h5>
              <ul class="text-grey">
                <li>Keep paragraphs short and focused on one idea</li>
                <li>Use headings to break up long sections</li>
                <li>Include relevant statistics and research where possible</li>
                <li>Make sure to properly cite sources</li>
                <li>Add images to make your post more engaging</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
   <x-user.footer>
   </x-user.footer>
  <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/owl-carousel/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/wow/wow.min.js') }}"></script>
  <script src="{{ asset('assets/js/theme.js') }}"></script>

  <script>
    $(document).ready(function() {
      
      $('.category-option').click(function() {
        $('.category-option').removeClass('active');
        $(this).addClass('active');
        $('#selected-category').val($(this).data('category'));
      });

      // Image preview
      $('#image').change(function(e) {
        if (e.target.files && e.target.files[0]) {
          const reader = new FileReader();

          reader.onload = function(e) {
            $('#image-preview').show();
            $('#image-preview img').attr('src', e.target.result);
          }

          reader.readAsDataURL(e.target.files[0]);
        }
      });

      $('[data-command]').click(function() {
        document.execCommand($(this).data('command'), false, null);
        updateCharacterCount();
      });

      function updateCharacterCount() {
        const content = $('#body').text();
        const charCount = content.length;
        $('.character-count').text(`${charCount} characters`);

        $('#body-textarea').val($('#body').html());
      }

      $('#body').on('input', updateCharacterCount);
      updateCharacterCount();

      new WOW().init();
    });
  </script>
</body>
</html>
