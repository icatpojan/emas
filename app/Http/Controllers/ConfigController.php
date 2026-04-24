<?php

namespace App\Http\Controllers;

use App\Type;
use App\Pattern;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $Type = Type::get();
        $Pattern = Pattern::get();
        return view('pages.config', compact('Type', 'Pattern'));
    }
}
