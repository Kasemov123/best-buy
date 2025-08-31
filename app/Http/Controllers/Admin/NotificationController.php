<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display a listing of the notifications.
     */
    public function index()
    {
        $notifications = Notification::where('is_admin', true)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('admin.notifications.index', compact('notifications'));
    }
}