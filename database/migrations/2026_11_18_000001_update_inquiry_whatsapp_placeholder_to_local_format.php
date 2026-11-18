<?php

use App\Models\SiteSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    public function up(): void
    {
        $existing = SiteSetting::query()->where('key', 'contact')->value('value');
        $existing = is_array($existing) ? $existing : [];

        $placeholder = $existing['inquiry_dialog_contact_placeholder'] ?? null;

        if (! is_array($placeholder)) {
            $placeholder = [];
        }

        foreach (['id', 'en'] as $locale) {
            $current = trim((string) ($placeholder[$locale] ?? ''));

            if ($current === '' || str_starts_with($current, '08') || str_contains($current, '08x')) {
                $placeholder[$locale] = '812xxxxxxx';
            }
        }

        $existing['inquiry_dialog_contact_placeholder'] = $placeholder;

        SiteSetting::updateOrCreate(['key' => 'contact'], ['value' => $existing]);
        Cache::forget('site_settings.contact');
    }

    public function down(): void
    {
        // Intentionally left blank.
    }
};
