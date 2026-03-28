<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Vaccination;
use Illuminate\Http\Request;

class VaccinationController extends Controller
{
    /**
     * Display all vaccinations
     */
    public function index()
    {
        $vaccinations = Vaccination::with('product')->latest()->get();
        return view('user.vaccinations.index', compact('vaccinations'));
    }
}