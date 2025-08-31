<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'message',
        'data',
        'link',
        'is_read',
        'is_admin',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'is_admin' => 'boolean',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create a notification for a specific user.
     */
    public static function createForUser($userId, $type, $message, $data = null, $link = null)
    {
        return self::create([
            'user_id' => $userId,
            'type' => $type,
            'message' => $message,
            'data' => $data,
            'link' => $link,
            'is_admin' => false,
        ]);
    }

    /**
     * Create a notification for admin.
     */
    public static function createForAdmin($type, $message, $data = null, $link = null)
    {
        return self::create([
            'type' => $type,
            'message' => $message,
            'data' => $data,
            'link' => $link,
            'is_admin' => true,
        ]);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }
}