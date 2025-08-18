<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class WelcomeController extends Controller
{
    public function index()
    { 
         $blogs = Blog::paginate(10);
        // $blogs = Blog::all();
        return view('welcome', compact('blogs'));
    }
}
