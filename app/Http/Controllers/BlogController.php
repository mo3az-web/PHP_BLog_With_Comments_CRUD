<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;



class BlogController extends Controller
{
    public function index()
    {
       $articles = Article::latest()->get();
      return view('blog', compact('articles'));
    }
   public function ViewPost($id){

       $article = Article::with('comments')->findOrFail($id);

       return view('single-post', compact('article'));
   }
    public function AddComment( Request $request, $id)
    {

$request->validate([

  'content'=> 'required|min:3'

          ]);

Comment::create([

               'article_id' => $id,
               'content' => $request->content,
               'name' => $request->guest_name // this is a nullable value

         ]);

         return back()->with('success','comment added!');

}
}