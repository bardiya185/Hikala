/**
 * 🇮🇷 تبدیل هر نوع خطای axios/شبکه/سرور به پیام فارسی قابل نمایش در Toast
 *
 * ترتیب اولویت: پیام فارسی بک‌اند → خطاهای اعتبارسنجی → خطای شبکه/تایم‌اوت → فال‌بک
 */
export function getApiErrorMessage(error, fallback = "مشکلی پیش آمد. لطفاً دوباره تلاش کنید.") {
  if (!error) return fallback;

  // پیام فارسی بک‌اند
  const apiMessage = error?.response?.data?.message;
  if (apiMessage && typeof apiMessage === "string") {
    return apiMessage;
  }

  // خطاهای اعتبارسنجی (فقط متن‌ها؛ نام فیلدهای انگلیسی نمایش داده نمی‌شوند)
  const errors = error?.response?.data?.errors;
  if (errors && typeof errors === "object") {
    const lines = Object.values(errors)
      .flat()
      .filter((msg) => typeof msg === "string" && msg.trim());
    if (lines.length) return lines.join("\n");
  }

  // بدون پاسخ از سرور (قطع اینترنت / سرور خاموش)
  if (error?.request && !error?.response) {
    return "ارتباط با سرور برقرار نشد. اتصال اینترنت خود را بررسی کنید.";
  }

  // تایم‌اوت
  if (error?.code === "ECONNABORTED") {
    return "زمان انتظار پاسخ سرور به پایان رسید. لطفاً دوباره تلاش کنید.";
  }

  return fallback;
}
