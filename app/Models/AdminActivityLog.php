<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class AdminActivityLog extends Model
{
    protected $table = 'admin_activity_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'module',
        'action',
        'subject_type',
        'subject_id',
        'subject_label',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Catat aktivitas admin untuk kebutuhan audit Superadmin.
     */
    public static function record(
        string $module,
        string $action,
        string $description,
        ?Model $subject = null,
        ?string $subjectLabel = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): ?self {
        try {
            $actor = $userId ? User::with('pegawai')->find($userId) : Auth::user();
            if (!$actor) {
                return null;
            }

            $userName = $actor->pegawai?->nama ?? $actor->name ?? $actor->email;
            $userRole = $actor->getRoleNames()->first() ?? 'Administrator';
            $req = app()->runningInConsole() ? null : request();

            return static::create([
                'user_id'       => $actor->id,
                'user_name'     => $userName,
                'user_role'     => $userRole,
                'module'        => $module,
                'action'        => $action,
                'subject_type'  => $subject ? get_class($subject) : null,
                'subject_id'    => $subject ? (string) $subject->getKey() : null,
                'subject_label' => $subjectLabel ? mb_substr($subjectLabel, 0, 250) : null,
                'description'   => $description,
                'old_values'    => !empty($oldValues) ? $oldValues : null,
                'new_values'    => !empty($newValues) ? $newValues : null,
                'ip_address'    => $req?->ip(),
                'user_agent'    => $req?->userAgent(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal mencatat audit aktivitas admin: ' . $e->getMessage());
            return null;
        }
    }
}
