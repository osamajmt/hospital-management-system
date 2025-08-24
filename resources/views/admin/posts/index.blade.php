

@extends('layouts.admin')

@section('content')
<div class="container mt-4">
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
                                       <td> <a href="/posts/{{ $post->id }}">  {{ Str::limit($post->title, 40) }} </a></td>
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
@endsection
