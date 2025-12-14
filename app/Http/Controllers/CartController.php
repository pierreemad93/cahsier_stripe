<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Course;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
    public function index()
    {

        return view("carts.index");
    }
    public function addToCart(Course $course)
    {
        $cart = Cart::firstOrCreate([
            'session_id' => session()->getId()
        ]);
        $cart->courses()->syncWithoutDetaching($course);

        $message = "{$course->title} Added Successfully to shopping cart";
        flash()->info($message);
        return redirect()->back();
    }
    public function removeFromCart(Course $course)
    {
        $cart = Cart::session()->first();
        abort_unless($cart , 404);
        $cart->courses()->detach($course);
        $message = "{$course->title} Removed Successfully from shopping cart";
        flash()->info($message);
        return redirect()->back();
    }
}
