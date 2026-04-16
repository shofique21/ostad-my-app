<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donar;

class DonarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $donars = Donar::when($search, function($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                 ->orWhere('email', 'like', "%{$search}%");
        })->get();
        
        return view('donars.index', compact('donars', 'search'));
    }
}
