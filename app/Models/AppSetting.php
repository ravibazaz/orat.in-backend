<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Key/value settings edited in admin (Settings → Notification, ...). */
class AppSetting extends Model
{
    protected $guarded = [];

    public static function get(string $key, $default = null)
    {
        $value = static::where('key', $key)->value('value');
        return ($value === null || $value === '') ? $default : $value;
    }

    public static function put(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Where admin notification emails go (new order, new registration).
     * Admin setting first (one or more addresses, comma-separated), else ADMIN_EMAIL from .env.
     */
    public static function adminNotificationEmails(): array
    {
        $raw = static::get('admin_notification_email', config('mail.admin_address'));
        return array_values(array_filter(array_map('trim', explode(',', (string) $raw)), function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        }));
    }
}
