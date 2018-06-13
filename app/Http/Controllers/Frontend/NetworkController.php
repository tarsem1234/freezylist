<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;

class NetworkController extends Controller
{

    public function networkSearch()
    {
        $states = state::get();

        return view('frontend.network_portal.search', compact('states'));
    }

    public function searchedNetwork(Request $request)
    {
        dd($request->all());
        $states = state::get();

        return view('frontend.network_portal.search', compact('states'));
    }
}