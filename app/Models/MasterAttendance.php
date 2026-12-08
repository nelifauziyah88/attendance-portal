<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MasterAttendance extends Model
{
    protected $table = 'master_attendance';

    protected $fillable = [
        'badge_id',
        'name',
        'department',
        'total_points',
        'whatsapp_number',
        'position',
        'project',
        'company',
        'is_manager',
    ];

    protected function casts(): array
    {
        return [
            'is_manager' => 'boolean',
            'total_points' => 'integer',
        ];
    }

    public function attendance(): HasOne
    {
        return $this->hasOne(Attendance::class, 'badge_id', 'badge_id');
    }

    public function invitation(): HasOne
    {
        return $this->hasOne(Invitation::class, 'badge_id', 'badge_id');
    }

    public function confirmation(): HasOne
    {
        return $this->hasOne(Confirmation::class, 'badge_id', 'badge_id');
    }
}
