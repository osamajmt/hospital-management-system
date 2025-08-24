<?php

namespace App\Http\Controllers;

use App\Mail\postPosted;
use App\Models\category;
use App\Models\doctor_profile;
use App\Models\post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PostController extends Controller
{
    //
       public function index(){
        if(Auth::user()){
         if(Auth::user()->user_type=='1'){
       $posts=post::all();
        return view('admin.posts.index',compact('posts'));
          }
          else{
        $posts=post::all();
        return view('user.posts.index',compact('posts'));
          }

        }

         else{
        $posts=post::all();
        return view('user.posts.index',compact('posts'));
          }
    }
    public function create(){
        $categories=category::all();
        return view('user.posts.create',compact('categories'));
    }

       public function edit(post $post){
        $categories=category::all();
        return view('user.posts.edit',compact('categories','post'));
    }
    public function store(Request $request){

            $validated = $request->validate([
                'title' => 'required|max:100',
                'body' => 'required|min:20',
                'category'=>'required',
                'image' => 'nullable|image|max:2048',
            ]);

        $imagePath  = null;

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('postimages'), $imageName);
            $imagePath=$imageName;
        } else {
            \Log::error('File upload failed or no file uploaded');
        }

            $category = Category::where('name', $validated['category'])->first();

            if (!$category) {
                return back()->with('error', 'Invalid category selected');
            }



        $doctorProfile = doctor_profile::where('user_id', Auth::id())->first();


        post::create([
            'doctor_id'=>$doctorProfile->id,
            'category_id'=>$category->id,
            'body'=>$validated['body'],
            'title'=>$validated['title'],
            'image'=>$imagePath,
            'date'=>now()->toDateString()
        ]);
        \Log::info('Creating user');
        Mail::to(Auth::user()->email)->send(new postPosted());
        return redirect('/posts');
    }


    public function update(Request $request,post $post){

          \Log::info('Store method called', $request->all());
            $validated = $request->validate([
                'title' => 'required|max:100',
                'body' => 'required|min:20',
                'category'=>'required',
                'image' => 'nullable|image|max:2048',
            ]);
        \Log::info('Validation passed', $validated);

    // Handle image upload
    $imagePath  = null;

    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('postimages'), $imageName);
        $imagePath=$imageName;
    } else {
        \Log::error('File upload failed or no file uploaded');
    }

        $category = Category::where('name', $validated['category'])->first();

        if (!$category) {
            return back()->with('error', 'Invalid category selected');
        }

        $post->update([
            'category_id'=>$category->id,
            'body'=>$validated['body'],
            'title'=>$validated['title'],
            'image'=>$imagePath,
            'date'=>now()->toDateString()
        ]);
        \Log::info('upadating post');
        return redirect('/posts');
    }


    public function show(post $post){
        $posts=post::all();
        $latestPosts=post::latest()->simplePaginate(3);
        $categories=category::all();
        return view('user.posts.show',compact('post',['posts','categories','latestPosts']));
    }
    public function showCategory(post $post){
         $category=$post->category;
         $posts=post::all();
         $categories=category::all();
         $latestPosts=post::latest()->simplePaginate(3);
         return view('user.posts.showWithCategory',compact('category',['posts','categories','latestPosts']));
    }
    public function showT(category $category){
         $posts=post::all();
         $categories=category::all();
         $latestPosts=post::latest()->simplePaginate(3);
         return view('user.posts.showCatgory',compact('category',['posts','latestPosts','categories']));
    }
    public function search(request $request){
      $search=$request->input('search');
      $posts=post::where('title','like',"%$search%")->get();
      return view('user.posts.index',compact('posts'));
    }
    public function destroy(post $post){
        $post->delete();
        return redirect('posts');
    }
}
