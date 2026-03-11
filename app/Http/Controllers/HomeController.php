<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident;
use Illuminate\Support\Facades\DB;
class HomeController extends Controller
{
    //
    public function index()
    {
        return view('home.index');
    } 
}