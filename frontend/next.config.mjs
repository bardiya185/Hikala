/** @type {import('next').NextConfig} */

const apiBase = process.env.NEXT_PUBLIC_BASE_URL || "http://localhost:8000";

// Allow images served from the configured backend host (local or Railway domain).
let backendHostname = null;
try {
  backendHostname = new URL(apiBase).hostname;
} catch {
  backendHostname = null;
}

const remotePatterns = [
  {
    protocol: "https",
    hostname: "laravel-q4runs.chbkn.dev",
    pathname: "/storage/**",
  },
  {
    protocol: "http",
    hostname: "localhost",
    port: "8000",
    pathname: "/storage/**",
  },
  // Laravel's artisan serve reports its host as 127.0.0.1:8000 in API URLs.
  {
    protocol: "http",
    hostname: "127.0.0.1",
    port: "8000",
    pathname: "/storage/**",
  },
];

if (backendHostname && !remotePatterns.some((p) => p.hostname === backendHostname)) {
  for (const protocol of ["http", "https"]) {
    const pattern = { protocol, hostname: backendHostname, pathname: "/storage/**" };
    if (protocol === "http" && backendHostname === "localhost") pattern.port = "8000";
    remotePatterns.push(pattern);
  }
}

const nextConfig = {
  output: "standalone",
  images: {
<<<<<<< HEAD
    // تصاویر مستقیم از مسیر /storage سرو می‌شوند (بدون بهینه‌ساز) تا هم در
    // پیش‌نمایش پشت پروکسی و هم روی لوکال بدون خطای optimizer کار کنند.
    unoptimized: true,
    remotePatterns,
  },
  async rewrites() {
    const backendUrl = process.env.BACKEND_URL || "http://127.0.0.1:8000";

    return [
      {
        source: "/api/:path*",
        destination: `${backendUrl}/api/:path*`,
      },
      {
        source: "/storage/:path*",
        destination: `${backendUrl}/storage/:path*`,
      },
      {
        source: "/sanctum/:path*",
        destination: `${backendUrl}/sanctum/:path*`,
      },
    ];
=======
    remotePatterns,
>>>>>>> origin/frontend
  },
};

export default nextConfig;