<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Pass example data to the view
        $data = [
            'title' => 'Evening in Yaman — Laravel Demo',
            'subtitle' => 'A simple HTML/CSS starter in Laravel'
        ];
        return view('home', $data);
    }
}
