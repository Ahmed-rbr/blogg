<?php

namespace App\Http\Controllers;

use App\Models\Blog;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
$blogs=Blog::with('user')->latest()->cursorPaginate(3);

        return view('welcome',compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


       $request->validate(
            [
                'title'=>['min:5','required'],
                'topic'=>['required'],
                'text'=>['min:50','required'],
'pic' => ['file', 'mimes:jpg,png,bmp', 'max:512'],
        ]);
       
 Auth::user()->blog()->create([
'user_id'=>Auth::user()->id,
'title'=>$request->title,
'topic'=>$request->topic,
'content'=>$request->text,

    
 ]);
    
return redirect('/')->with('success','blog created');


    }
    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {

        return view('blog.show',compact('blog')); 
    
    

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
                $this->authorize('update',$blog);

       return view('blog.edite',compact('blog')); 
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  Blog $blog)
    {
        $this->authorize('update',$blog);
                
           $request->validate(
            [
                'title'=>['min:5','required'],
                'topic'=>['required'],
                'text'=>['min:50','required'],
'pic' => ['file', 'mimes:jpg,png,bmp', 'max:512'],
        ]);
       
        $blog->update([

           'user_id'=>Auth::user()->id,
'title'=>$request->title,
'topic'=>$request->topic,
'content'=>$request->text, 
        ]);
        

       return redirect(route('blog.show',$blog)); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
          $this->authorize('delete', $blog);
            
    $blog->delete();

      return redirect('/') ; 
    }
    
}
