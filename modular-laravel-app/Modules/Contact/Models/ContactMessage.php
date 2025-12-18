<?php

namespace Modules\Contact\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'read_at',
        'read_by',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    
    public function reader()
    {
        return $this->belongsTo(User::class, 'read_by');
    }

    
    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    
    public function markAsRead($userId = null)
    {
        $this->update([
            'status' => 'read',
            'read_at' => now(),
            'read_by' => $userId ?? auth()->id(),
        ]);
    }
}

