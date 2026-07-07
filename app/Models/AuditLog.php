<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_type', 'actor_id', 'actor_name', 'actor_email',
        'entity_type', 'entity_id', 'action',
        'old_values', 'new_values', 'description',
        'ip_address', 'user_agent', 'browser', 'device', 'url', 'method',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function actor()
    {
        return $this->morphTo();
    }

    public function getActionBadgeAttribute(): string
    {
        $map = [
            'login'    => 'bg-success',
            'logout'   => 'bg-secondary',
            'create'   => 'bg-primary',
            'update'   => 'bg-warning text-dark',
            'delete'   => 'bg-danger',
            'suspend'  => 'bg-danger',
            'activate' => 'bg-success',
        ];
        $class = $map[$this->action] ?? 'bg-secondary';
        return '<span class="badge ' . $class . '">' . ucfirst($this->action) . '</span>';
    }

    public function scopeRecent($query, int $limit = 50)
    {
        return $query->latest()->limit($limit);
    }
}
