<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    //
    public function index()
    {
        // dd(session()->getId()); // Session As Guest
        $courses = Course::all();
        // $cart = Cart::where("session_id", session()->getId())->first(); //checking if course exists in the cart 
        return view("welcome", ['courses' => $courses]);
    }

    public function show(Course $course)
    {
        return view("courses.show", ['course' => $course]);
    }
}
