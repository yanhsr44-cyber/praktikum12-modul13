<?php
namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $title = "Halaman Home";
        $message = "Selamat datang di halaman Home Laravel 13.";

        return view('home', compact('title', 'message'));
    }
}
