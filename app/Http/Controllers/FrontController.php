<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    //

    public function index()
    {
        $data = Invitation::all();
        return view('index', compact('data'));
    }

    public function show($slug)
    {
        $data = Invitation::where('slug', $slug)->firstOrFail();
        return view('index', compact('data'));
    }
}
