<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // Page d'accueil du site
    public function home()
    {
        return view('home');
    }
}
