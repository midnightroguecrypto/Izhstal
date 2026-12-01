<?php

namespace App\View\Composers;

use App\Models\Venue;
use Illuminate\View\View;

class VenueMenuComposer
{
    public function compose(View $view)
    {
         
        $view->with('globalVenues', Venue::all());
    }
}