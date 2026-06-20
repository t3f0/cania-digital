"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

export default function Hero() {
  const sectionRef = useRef<HTMLElement>(null);
  const titleRef = useRef<HTMLHeadingElement>(null);
  const subtitleRef = useRef<HTMLParagraphElement>(null);
  const ctaRef = useRef<HTMLDivElement>(null);
  const bgRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!sectionRef.current || !titleRef.current) return;

    const words = titleRef.current.querySelectorAll(".word");

    const ctx = gsap.context(() => {
      const tl = gsap.timeline({ delay: 0.3 });

      tl.fromTo(
        words,
        { y: 80, opacity: 0 },
        {
          y: 0,
          opacity: 1,
          duration: 1,
          stagger: 0.08,
          ease: "cubic-bezier(0.76, 0, 0.24, 1)",
        }
      )
        .fromTo(
          subtitleRef.current,
          { y: 30, opacity: 0 },
          { y: 0, opacity: 1, duration: 0.8, ease: "cubic-bezier(0.76, 0, 0.24, 1)" },
          "-=0.4"
        )
        .fromTo(
          ctaRef.current,
          { y: 20, opacity: 0 },
          { y: 0, opacity: 1, duration: 0.6, ease: "cubic-bezier(0.76, 0, 0.24, 1)" },
          "-=0.3"
        );

      gsap.to(titleRef.current, {
        scale: 0.85,
        opacity: 0,
        y: -60,
        ease: "none",
        scrollTrigger: {
          trigger: sectionRef.current,
          start: "top top",
          end: "bottom top",
          scrub: 1,
        },
      });

      gsap.to(bgRef.current, {
        y: 120,
        ease: "none",
        scrollTrigger: {
          trigger: sectionRef.current,
          start: "top top",
          end: "bottom top",
          scrub: true,
        },
      });
    });

    return () => ctx.revert();
  }, []);

  const titleWords = ["Dijital", "Dünyada", "Fark", "Yarat"];

  return (
    <section
      ref={sectionRef}
      className="relative min-h-screen flex items-center justify-center overflow-hidden bg-bg-primary"
    >
      <div
        ref={bgRef}
        className="absolute inset-0 -z-10"
        style={{
          background:
            "radial-gradient(ellipse 80% 60% at 50% -20%, rgba(0,102,204,0.12) 0%, transparent 70%), radial-gradient(ellipse 60% 40% at 80% 80%, rgba(0,102,204,0.06) 0%, transparent 60%)",
        }}
      />

      <div className="max-w-7xl mx-auto px-6 text-center">
        <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-border bg-bg-secondary text-text-secondary text-sm mb-8">
          <span className="w-1.5 h-1.5 rounded-full bg-accent animate-pulse" />
          Dijital Ajans & Yazılım
        </div>

        <h1
          ref={titleRef}
          className="text-6xl md:text-8xl lg:text-[100px] font-bold text-text-primary leading-[1.05] tracking-tight mb-6"
          style={{ display: "flex", flexWrap: "wrap", justifyContent: "center", gap: "0.35em" }}
        >
          {titleWords.map((word, i) => (
            <span key={i} className="word overflow-hidden" style={{ display: "inline-block" }}>
              {word}
            </span>
          ))}
        </h1>

        <p
          ref={subtitleRef}
          className="max-w-2xl mx-auto text-lg md:text-xl text-text-secondary leading-relaxed mb-10"
        >
          Web tasarım, yazılım geliştirme, SEO, sosyal medya ve dijital
          pazarlama ile markanızı bir üst seviyeye taşıyoruz.
        </p>

        <div ref={ctaRef} className="flex items-center justify-center gap-4">
          <a
            href="#iletisim"
            className="px-8 py-4 bg-accent text-white text-base font-medium rounded-full hover:bg-accent-hover transition-all duration-300 hover:scale-105"
          >
            Projenizi Başlatalım
          </a>
          <a
            href="#hizmetler"
            className="px-8 py-4 border border-border text-text-primary text-base font-medium rounded-full hover:border-accent hover:text-accent transition-all duration-300"
          >
            Hizmetlerimiz
          </a>
        </div>
      </div>

      <div className="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-text-secondary">
        <span className="text-xs tracking-widest uppercase">Keşfet</span>
        <div className="w-px h-12 bg-gradient-to-b from-border to-transparent animate-pulse" />
      </div>
    </section>
  );
}
