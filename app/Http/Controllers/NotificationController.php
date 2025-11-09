<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notes = AppNotification::where('user_id', $user->id)->latest()->get();
        return view('notifications.index', compact('notes'));
    }
}
