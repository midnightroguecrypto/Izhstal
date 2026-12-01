<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function show($slug)
    {
         
        $building = Building::where('slug', $slug)->firstOrFail();

         
        $halls = $building->venues;

        return view('venues.show', compact('building', 'halls'));
    }
}