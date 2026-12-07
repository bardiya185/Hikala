<?php

if (! function_exists('storage_url')) {
    /**
     * 🖼️ ساخت آدرس نسبی برای فایل‌های storage
     *
     * آدرس‌ها نسبی برمی‌گردند تا هم روی لوکال‌هاست و هم پشت پروکسی/پیش‌نمایش
     * (مثل rewrites فایل next.config.mjs) بدون وابستگی به هاست درست کار کنند.
     */
    function storage_url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return '/storage/' . ltrim($path, '/');
    }
}
