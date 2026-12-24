<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'timer_enabled' => 'boolean',
            'timer_duration' => 'integer',
            'timer_ends_at' => 'datetime',
            'status' => 'string',
        ];
    }

    /** Admins enter and read schedule times in India time; the app stores UTC. */
    public const SCHEDULE_TIMEZONE = 'Asia/Kolkata';

    /** Banners the site may show right now: active, and inside their schedule when scheduling is on. */
    public function scopeShownNow($query)
    {
        $now = now('UTC');
        return $query->where('status', 'active')->where(function ($q) use ($now) {
            $q->where('schedule_enabled', false)->orWhere(function ($s) use ($now) {
                $s->where(fn ($a) => $a->whereNull('schedule_starts_at')->orWhere('schedule_starts_at', '<=', $now))
                  ->where(fn ($b) => $b->whereNull('schedule_ends_at')->orWhere('schedule_ends_at', '>', $now));
            });
        });
    }

    /** For the admin list: null (not scheduled), 'upcoming', 'live' or 'ended'. */
    public function scheduleState(): ?string
    {
        if (!$this->schedule_enabled) return null;
        $now = now('UTC');
        if ($this->schedule_starts_at && \Carbon\Carbon::parse($this->schedule_starts_at, 'UTC')->greaterThan($now)) return 'upcoming';
        if ($this->schedule_ends_at && \Carbon\Carbon::parse($this->schedule_ends_at, 'UTC')->lessThanOrEqualTo($now)) return 'ended';
        return 'live';
    }

    /** Schedule time as India time, for the form (Y-m-d\TH:i) or the list (d M Y, h:i A). */
    public function scheduleLocal(string $column, string $format = 'Y-m-d\TH:i'): string
    {
        return $this->$column ? \Carbon\Carbon::parse($this->$column, 'UTC')->setTimezone(self::SCHEDULE_TIMEZONE)->format($format) : '';
    }
}
