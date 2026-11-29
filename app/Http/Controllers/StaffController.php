<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller
{
    public function index() {
        $staff =Staff::orderBy("name")->get();
        return view("staff.index", ["staff" => $staff]);
    }
}
