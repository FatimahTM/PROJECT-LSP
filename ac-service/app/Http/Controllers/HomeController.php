<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'services' => Service::orderBy('price')->get(),
            'announcements' => Announcement::latest()->take(3)->get(),
        ]);
    }
}
