import Image from "next/image";
import Link from "next/link";
import React from "react";

function CardShop({ data }) {
  console.log(data);
  const banners = data?.banners || [];

  return (
    <div className="grid grid-cols-4 gap-5  ">
      {banners?.map((banner) =>{
        const targetUrl = banner?.url;
        if (!targetUrl || !banner?.image) return null;
        const hasQuery = targetUrl.includes('?');
        const href = `${targetUrl}${hasQuery ? '&' : '?'}source=banner&bannerId=${banner.id}`;
        const imageSrc = typeof banner.image === "string"
          ? banner.image
          : banner.image?.image_url || banner.image?.url || "";
        if (!imageSrc) return null;
        console.log();
       return (
          <Link
          key={banner.id}
          href={href}
          >
          <Image
            unoptimized
            src={imageSrc}
            width={200}
            height={200}
            className="w-full h-full rounded-lg"
            alt=""
            />
        </Link>
       )
      })}
    </div>
  );
}

export default CardShop;
