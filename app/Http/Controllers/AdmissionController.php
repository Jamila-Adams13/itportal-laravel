<?php

namespace App\Http\Controllers;



class AdmissionController extends Controller
{

    public function __invoke()
    {
        return view("admission", [
            "applyUrl"=> config("portal.apply_url"),
        ]);
    }
}

