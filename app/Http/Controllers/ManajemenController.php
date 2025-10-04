<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManajemenController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Welcome, Manajemen!'
        ]);
    }
}
