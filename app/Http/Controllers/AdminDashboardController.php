<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
public function index(): View
{
    return view('dashboard', [
        'messages' => Message::orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15),
    ]);
}



}