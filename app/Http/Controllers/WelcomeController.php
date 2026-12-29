<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WelcomeController extends Controller
{
    public function index()
    {
        $products = Product::getAllProduct();
        return view('home', ['products' => $products]);
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function makeFullName(Request $request)
    {
        $fullName = $request->first_name.' '.$request->last_name;
        return back()->with('full_name', $fullName);
    }
}