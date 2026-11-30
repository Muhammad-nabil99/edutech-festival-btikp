<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class EvaluationImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'user_id',
        'jury_role',
        'image_path',
        'caption',
    ];

    protected $appends = [
        'image_url',
        'judge_display_name',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function getJudgeDisplayNameAttribute(): string
    {
        $name = $this->user?->name ?? ('Juri ' . $this->jury_role);

        return "Juri {$this->jury_role} - {$name}";
    }
}
