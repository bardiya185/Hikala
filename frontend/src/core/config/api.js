import axios from "axios";
import { getCookie, setCookie, removeCookie } from "../utils/cookie";

const baseURL = process.env.NEXT_PUBLIC_BASE_URL;

const api = axios.create({
  baseURL,
});

api.interceptors.request.use(
  (request) => {
    const accessToken = getCookie("access_token");
    if (accessToken) {
      request.headers["Authorization"] = `Bearer ${accessToken}`;
    }
    return request;
  },
  (error) => Promise.reject(error)
);

api.interceptors.response.use(
  (response) => {
    return response;
  },
  async (error) => {
    const originalRequest = error.config;
    
    const status = error.response ? error.response.status : null;
    const isAuthEndpoint =
      originalRequest?.url?.includes("/check-otp") ||
      originalRequest?.url?.includes("/refresh-token");

    if (status === 401 && originalRequest && !originalRequest._retry && !isAuthEndpoint) {
      originalRequest._retry = true;

      try {
        const res = await getNewTokens();
        
        if (res?.status === 200 && res?.data?.access_token) {
          const newAccessToken = res.data.access_token;
          
          setCookie("access_token", newAccessToken, 30);
          
          originalRequest.headers["Authorization"] = `Bearer ${newAccessToken}`;
          return api(originalRequest);
        }

        removeCookie("access_token");
        removeCookie("refresh_token");
      } catch (refreshError) {
        console.error("Refresh token failed:", refreshError);
        removeCookie("access_token");
        removeCookie("refresh_token");
        return Promise.reject(refreshError);
      }
    } 

    return Promise.reject(error);
  }
);

export default api;

const getNewTokens = async () => {
  const refreshToken = getCookie("refresh_token");
  if (!refreshToken) return null;
  
  try {
    
    const response = await axios.post(`${baseURL}/api/refresh-token`, {
      refresh_token: refreshToken
    });
    return response;
  } catch (error) {
    console.error("Error fetching new tokens:", error);
    throw error;
  }
};