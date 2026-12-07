import { useQuery, useQueryClient } from "@tanstack/react-query";

import api from "../config/api";
import { getCookie } from "../utils/cookie";
import { getGuestSessionId } from "../utils/gustSession";

const isLoggedIn = () => !!getCookie("access_token");

export const useGetUserData = ()=>{
    const queryFn =()=> api.get("/api/who-am-i")
    const queryKey = ['user-data']
    return useQuery({queryKey,queryFn,enabled: isLoggedIn()})
}

export const useGetMainCategories = ()=>{
    const queryFn = ()=>api.get("/api/categories")
    const queryKey = ["categories-data"]
    return useQuery({queryKey,queryFn})
}

export const useGetSubCategory = (activeId) => {
  const queryKey = ["subCategory", activeId];
  
  
  const queryFn = () => api.get(`/api/categories/${activeId}`); 
  
  return useQuery({
    queryKey,
    queryFn,
    enabled: !!activeId, 
  });
};


export const useGetBrandsFilter = () => {  
  const queryFn = () => api.get("/api/brands");
  const queryKey = ["brands-filter"];
  
  return useQuery({
    queryFn,
    queryKey,
    select: (response) => response?.data?.data || [], 
  });
};

const searchProducts = async (query) => {
  const res = await api.get(`/api/products`, {
    params: { search: query, },
  });
  return res.data;
};

export function useSearchProducts(query) {
  return useQuery({
    queryKey: ["search-products", query],
    queryFn: () => searchProducts(query),
    enabled: query.trim().length >= 2, 
    staleTime: 1000 * 30,
  });
}

const fetchCart = async () => {
  const sessionId = getGuestSessionId();

  const res = await api.get("/api/cart", {
    headers: {
      "X-Session-Id": sessionId,
    },
  });

  return res.data;
};

export function useCart() {
  return useQuery({
    queryKey: ["cart"],
    queryFn: fetchCart,
  });
}

export const useGetCommentProduct = (productId)=>{
  const queryKey = ["comments",productId]
  const queryFn = ()=>api.get(`/api/products/${productId}/reviews`)

  return useQuery({queryKey,queryFn})
}



export const useGetWishlist = (perPage = 10) => {
  const queryKey = ["wishlist", perPage];

  const queryFn = async () => {
    const response = await api.get("/api/wishlist", {
      params: {
        "per-page": perPage,
      },
    });

    return response?.data ?? [];
  };

  return useQuery({
    queryKey,
    queryFn,
    enabled: isLoggedIn(),
    retry:3,
    refetchOnWindowFocus: true,
  });
};

export const useGetCategoriesHomePage = ()=>{
    const queryFn = async ()=>{
     const response = await api.get("/api/categories")
      return response?.data ?? [];
      
    }
    const queryKey = ["categories-data_p"]
    return useQuery({queryKey,queryFn})
}

export const useGetProvinces = () => {
  return useQuery({
    queryKey: ["provinces"],
    queryFn: async () => {
      const response = await api.get("/api/provinces");

      return response?.data?.data || [];
    },
    staleTime: 1000 * 60 * 60,
  });
};

export const useGetCities = (provinceId) => {
  return useQuery({
    queryKey: ["cities", provinceId],
    queryFn: async () => {
      const response = await api.get("/api/cities", {
        params: {
          province_id: provinceId,
        },
      });

      return response?.data?.data || [];
    },
    enabled: Boolean(provinceId),
    staleTime: 1000 * 60 * 60,
  });
};

export const useGetAddresses = () => {
  return useQuery({
    queryKey: ["addresses"],
    queryFn: async () => {
      // کاربر مهمان آدرس ندارد؛ درخواست اضافه به سرور نفرستیم
      if (!isLoggedIn()) return { data: [] };

      const response = await api.get("/api/addresses", {
        params: {
          page: 1,
          per_page: 50,
        },
      });

      return response?.data || {};
    },
    enabled: isLoggedIn(),
  });
};






export const useWishlistIds = () => {
  return useQuery({
    queryKey: ["wishlist_ids"],
    queryFn: async () => {
      if (!isLoggedIn()) return [];

      const response = await api.get("/api/wishlist");

      const items = response?.data?.data ?? response?.data ?? [];

         const ids = Array.isArray(items)
        ? items.map((item) => item?.product_id ?? item?.id ?? item)
        : [];

      return ids.filter(Boolean);
    },
    staleTime: 10 * 60 * 1000,
    gcTime: 30 * 60 * 1000,
    refetchOnMount: false,
    refetchOnWindowFocus: false,
  });
};


// ============================================================
// GET ORDERS LIST
// ============================================================

export function useGetOrders() {
  return useQuery({
    queryKey: ["orders"],
    queryFn: async () => {
      const response = await api.get("/api/orders");
      return response.data;
    },
  });
}

// ============================================================
// GET SINGLE ORDER
// ============================================================

export function useGetOrder(orderId) {
  return useQuery({
    queryKey: ["order", orderId],
    queryFn: async () => {
      const response = await api.get(`/api/orders/${orderId}`);
      return response.data;
    },
    enabled: !!orderId,
  });
}

// ============================================================
// GET DELIVERY OPTIONS (based on cart items)
// ============================================================

export function useGetDeliveryOptions() {
  return useQuery({
    queryKey: ["delivery-options"],
    queryFn: async () => {
      const response = await api.get("/api/orders/delivery/options");
      return response.data;
    },
  });
}

// ============================================================
// GET NOTIFICATIONS
// ============================================================

export function useGetNotifications() {
  return useQuery({
    queryKey: ["notifications"],
    queryFn: async () => {
      const response = await api.get("/api/notifications");
      return response.data;
    },
    enabled: isLoggedIn(),
  });
}

