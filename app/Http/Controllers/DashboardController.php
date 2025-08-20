<?php

namespace App\Http\Controllers;
use App\Models\Prestamo;

class DashboardController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::get();
        return view('dashboard',compact('prestamos'));
    }
}