<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->get();
        return view('user.services', compact('services'));
    }

    public function explore()
    {
        $services = Service::where('is_active', true)->get();
        return view('user.explore-services', compact('services'));
    }
}
