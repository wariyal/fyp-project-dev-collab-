<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Clientcontroller extends Controller
{
    public function client_index()
    {
        return view('client.dashboard');
    }
}
