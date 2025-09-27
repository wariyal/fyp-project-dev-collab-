<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Freelancercontroller extends Controller
{
    public function freelancer_index()
    {
        return view('freelance.dashboard');
    }
    
}
