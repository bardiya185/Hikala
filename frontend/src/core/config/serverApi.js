/**
 * 🌐 آدرس بک‌اند فقط برای فراخوانی‌های سمت سرور (Server Components)
 *
 * فراخوانی‌های مرورگر از مسیرهای نسبی (/api/...) استفاده می‌کنند که از طریق
 * rewrites فایل next.config.mjs به بک‌اند پروکسی می‌شوند؛ اما fetch سمت سرور
 * در Next.js به یک آدرس مطلق نیاز دارد.
 */
export const serverBaseUrl =
  process.env.BACKEND_INTERNAL_URL ||
  process.env.SERVER_BASE_URL ||
  process.env.NEXT_PUBLIC_BASE_URL ||
  "http://127.0.0.1:8000";
