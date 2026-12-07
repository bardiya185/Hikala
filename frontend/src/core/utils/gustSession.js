export function getGuestSessionId() {
  if (typeof window === "undefined") return null;

  try {
    let sessionId = localStorage.getItem("guest_session_id");

    if (!sessionId) {
      sessionId = `guest-${generateUuid()}`;
      localStorage.setItem("guest_session_id", sessionId);
    }

    return sessionId;
  } catch (error) {
    console.error("Guest session error:", error);
    return null;
  }
}

export function clearGuestSessionId() {
  if (typeof window === "undefined") return;

  try {
    localStorage.removeItem("guest_session_id");
  } catch (error) {
    console.error("Clear guest session error:", error);
  }
}
function generateUuid() {
  if (typeof crypto !== "undefined" && typeof crypto.randomUUID === "function") {
    return crypto.randomUUID();
  }

  // Fallback برای مرورگرها یا محیط‌هایی بدون crypto.randomUUID
  return "xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx".replace(/[xy]/g, (char) => {
    const random = (Math.random() * 16) | 0;
    const value = char === "x" ? random : (random & 0x3) | 0x8;
    return value.toString(16);
  });
}
