<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Check if the notification belongs to the current user or is for admin
        if (($notification->user_id && $notification->user_id != auth()->id()) || 
            ($notification->is_admin && !auth()->user()->isAdmin())) {
            abort(403);
        }
        
        $notification->markAsRead();
        
        // Redirect to the notification link if available
        if ($notification->link) {
            return redirect($notification->link);
        }
        
        return redirect()->back();
    }
    
    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        if (auth()->user()->isAdmin()) {
            Notification::where('is_admin', true)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        } else {
            Notification::where('user_id', auth()->id())
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }
        
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }
}