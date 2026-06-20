"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import AnimatedText from "@/components/ui/AnimatedText";

const testimonials = [
  { quote: "Cania Digital ile çalışmak işimizi tamamen dönüştürdü. Organik trafiğimiz 6 ayda %240 arttı.", author: "Kemal Şahin", company: "TechStart" },
  { quote: "Web sitemiz artık bir satış makinesine döndü. Dönüşüm oranımız 3 katına çıktı.", author: "Ayşe Öz", company: "Retail Pro" },
  { quote: "Sosyal medya yönetimi için en iyi karar. Takipçilerimiz ve etkileşimlerimiz inanılmaz büyüdü.", author: "Caner Yıldız", company: "FoodChain" },
  { quote: "Geliştirdikleri yazılım sayesinde operasyonel verimliliğimiz %60 arttı.", author: "Deniz Kara", company: "LogiTech" },
  { quote: "Marka kimliğimizi baştan aşağı yenilediler. Müşterilerimizden çok olumlu geri dönüşler alıyoruz.", author: "Pelin Çelik", company: "DesignHub" },
  { quote: "ROI açısından şimdiye kadar çalıştığımız en iyi ajans. Kesinlikle tavsiye ediyorum.", author: "Burcu Tan", company: "GrowthCo" },
];

function MarqueeRow({ items, direction }: { items: typeof testimonials; direction: "left" | "right" }) {
  const rowRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!rowRef.current) return;
    const totalWidth = rowRef.current.scrollWidth / 2;
    const xStart = direction === "left" ? 0 : -totalWidth;
    const xEnd = direction === "left" ? -totalWidth : 0;

    const tween = gsap.fromTo(
      rowRef.current,
      { x: xStart },
      { x: xEnd, duration: 30, ease: "none", repeat: -1 }
    );

    const el = rowRef.current;
    const pause = () => tween.pause();
    const resume = () => tween.resume();
    el.addEventListener("mouseenter", pause);
    el.addEventListener("mouseleave", resume);

    return () => {
      tween.kill();
      el.removeEventListener("mouseenter", pause);
      el.removeEventListener("mouseleave", resume);
    };
  }, [direction]);

  const doubled = [...items, ...items];

  return (
    <div className="overflow-hidden">
      <div ref={rowRef} className="flex gap-4 will-change-transform">
        {doubled.map((t, i) => (
          <div key={i} className="flex-shrink-0 w-[380px] p-6 bg-white rounded-2xl border border-border">
            <p className="text-text-primary leading-relaxed mb-4 line-clamp-3">&quot;{t.quote}&quot;</p>
            <div>
              <div className="font-semibold text-text-primary">{t.author}</div>
              <div className="text-accent text-sm">{t.company}</div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}

export default function Testimonials() {
  return (
    <section className="py-32 bg-bg-secondary overflow-hidden">
      <div className="max-w-7xl mx-auto px-6 mb-16">
        <span className="text-accent text-sm font-medium tracking-widest uppercase">Referanslar</span>
        <AnimatedText
          text="Müşterilerimiz Ne Diyor"
          tag="h2"
          className="text-5xl md:text-6xl font-bold text-text-primary mt-4 leading-tight tracking-tight"
        />
      </div>
      <div className="flex flex-col gap-4">
        <MarqueeRow items={testimonials} direction="left" />
        <MarqueeRow items={testimonials} direction="right" />
      </div>
    </section>
  );
}
