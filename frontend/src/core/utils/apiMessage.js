export function getSuccessMessage(
  result,
  fallback = "عملیات با موفقیت انجام شد"
) {
  if (
    result &&
    typeof result === "object" &&
    "config" in result &&
    "status" in result
  ) {
    return result?.data?.message || fallback;
  }

  return result?.message || result?.data?.message || fallback;
}

export function getErrorMessage(
  error,
  fallback = "خطایی رخ داد. لطفاً دوباره تلاش کنید."
) {
  const responseData = error?.response?.data;

  if (responseData) {
    const validationErrors = responseData?.errors;
    if (validationErrors && typeof validationErrors === "object") {
      const messages = Object.values(validationErrors)
        .flat()
        .filter((msg) => typeof msg === "string" && msg.trim());
      if (messages.length > 0) {
        return [...new Set(messages)].join("\n");
      }
    }

    if (
      typeof responseData?.message === "string" &&
      responseData.message.trim()
    ) {
      return responseData.message;
    }
  }

  if (error?.request && !error?.response) {
    return "پاسخی از سرور دریافت نشد. لطفاً اتصال اینترنت خود را بررسی کنید.";
  }

  if (
    !error?.response &&
    typeof error?.message === "string" &&
    error.message.trim()
  ) {
    return error.message;
  }

  return fallback;
}
