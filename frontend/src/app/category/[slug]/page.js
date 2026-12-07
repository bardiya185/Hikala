import { redirect } from "next/navigation";

export default async function CategoryPage({ params, searchParams }) {
  const { slug } = await params;
  const filters = await searchParams;

  console.log("CATEGORY SLUG:", slug);
  console.log("FILTERS:", filters);

  // گرفتن محصولات دسته‌بندی
  const query = new URLSearchParams(
    Object.entries(filters || {}).filter(([, v]) => v !== undefined && v !== null && v !== "")
  ).toString();

  redirect(`/search/${encodeURIComponent(slug)}${query ? `?${query}` : ""}`);
}