"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

export default function Hero() {
  const sectionRef = useRef<HTMLElement>(null);
  const titleRef = useRef<HTMLHeadingElement>(null);
  const subtitleRef = useRef<HTMLParagraphElement>(null);
  const ctaRef = useRef<HTMLDivElement>(null);
  const badgeRef = useRef<HTMLDivElement>(null);
  const bgRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!sectionRef.current || !titleRef.current) return;

    const words = titleRef.current.querySelectorAll(".word");

    const ctx = gsap.context(() => {
      // Use .from() so elements default to visible — GSAP animates FROM zero state
      const tl = gsap.timeline({ delay: 0.2 });

      tl.from(badgeRef.current, {
        y: 20,
        opacity: 0,
        duration: 0.6,
        ease: "cubic-bezier(0.76, 0, 0.24, 1)",
      })
        .from(
          words,
          {
            y: 100,
            opacity: 0,
            duration: 1,
            stagger: 0.1,
            ease: "cubic-bezier(0.76, 0, 0.24, 1)",
          },
          "-=0.3"
        )
        .from(
          subtitleRef.current,
          { y: 30, opacity: 0, duration: 0.8, ease: "cubic-bezier(0.76, 0, 0.24, 1)" },
          "-=0.5"
        )
        .from(
          ctaRef.current,
          { y: 20, opacity: 0, duration: 0.7, ease: "cubic-bezier(0.76, 0, 0.24, 1)" },
          "-=0.4"
        );

      // Parallax out on scroll
      gsap.to(titleRef.current, {
        scale: 0.88,
        opacity: 0,
        y: -80,
        ease: "none",
        scrollTrigger: {
          trigger: sectionRef.current,
          start: "top top",
          end: "60% top",
          scrub: 1.2,
        },
      });

      gsap.to(bgRef.current, {
        y: 160,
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
      className="relative min-h-screen flex items-center justify-center overflow-hidden"
      style={{ background: "#0a0a0f" }}
    >
      {/* Rich layered background */}
      <div ref={bgRef} className="absolute inset-0 -z-10">
        {/* Primary blue glow - top center */}
        <div
          className="absolute"
          style={{
            top: "-10%",
            left: "50%",
            transform: "translateX(-50%)",
            width: "900px",
            height: "700px",
            background: "radial-gradient(ellipse at center, rgba(0,102,204,0.45) 0%, rgba(0,60,150,0.2) 40%, transparent 70%)",
            filter: "blur(40px)",
          }}
        />
        {/* Secondary accent - bottom right */}
        <div
          className="absolute"
          style={{
            bottom: "0",
            right: "-10%",
            width: "600px",
            height: "600px",
            background: "radial-gradient(ellipse at center, rgba(0,180,255,0.18) 0%, transparent 65%)",
            filter: "blur(60px)",
          }}
        />
        {/* Subtle left accent */}
        <div
          className="absolute"
          style={{
            top: "30%",
            left: "-5%",
            width: "400px",
            height: "500px",
            background: "radial-gradient(ellipse at center, rgba(80,0,200,0.12) 0%, transparent 65%)",
            filter: "blur(80px)",
          }}
        />
        {/* Fine grid overlay */}
        <div
          className="absolute inset-0"
          style={{
            backgroundImage:
              "linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px)",
            backgroundSize: "80px 80px",
          }}
        />
      </div>

      {/* Floating decorative orbs */}
      <div
        className="absolute"
        style={{
          top: "15%",
          right: "8%",
          width: "320px",
          height: "320px",
          borderRadius: "50%",
          border: "1px solid rgba(0,102,204,0.2)",
          background: "radial-gradient(circle at 40% 40%, rgba(0,102,204,0.08), transparent)",
        }}
      />
      <div
        className="absolute"
        style={{
          bottom: "20%",
          left: "5%",
          width: "200px",
          height: "200px",
          borderRadius: "50%",
          border: "1px solid rgba(0,150,255,0.15)",
          background: "radial-gradient(circle, rgba(0,150,255,0.06), transparent)",
        }}
      />

      {/* Content */}
      <div className="relative z-10 max-w-7xl mx-auto px-6 text-center">
        <div
          ref={badgeRef}
          className="inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm mb-10"
          style={{
            background: "rgba(0,102,204,0.15)",
            border: "1px solid rgba(0,102,204,0.3)",
            color: "rgba(100,180,255,0.9)",
            backdropFilter: "blur(10px)",
          }}
        >
          <span
            className="w-1.5 h-1.5 rounded-full animate-pulse"
            style={{ background: "#4db8ff" }}
          />
          Dijital Ajans & Yazılım
        </div>

        <h1
          ref={titleRef}
          className="font-bold leading-[1.0] tracking-tight mb-8"
          style={{
            fontSize: "clamp(52px, 8vw, 110px)",
            display: "flex",
            flexWrap: "wrap",
            justifyContent: "center",
            gap: "0.3em",
            color: "#ffffff",
          }}
        >
          {titleWords.map((word, i) => (
            <span
              key={i}
              className="word"
              style={{ display: "inline-block", overflow: "hidden" }}
            >
              <span
                style={{
                  display: "inline-block",
                  background: i === 2 ? "linear-gradient(135deg, #0066CC, #4db8ff)" : "none",
                  WebkitBackgroundClip: i === 2 ? "text" : "unset",
                  WebkitTextFillColor: i === 2 ? "transparent" : "inherit",
                  backgroundClip: i === 2 ? "text" : "unset",
                }}
              >
                {word}
              </span>
            </span>
          ))}
        </h1>

        <p
          ref={subtitleRef}
          className="max-w-2xl mx-auto leading-relaxed mb-12"
          style={{
            fontSize: "clamp(16px, 1.25vw, 20px)",
            color: "rgba(200,210,230,0.7)",
          }}
        >
          Web tasarım, yazılım geliştirme, SEO, sosyal medya ve dijital
          pazarlama ile markanızı bir üst seviyeye taşıyoruz.
        </p>

        <div ref={ctaRef} className="flex items-center justify-center gap-4 flex-wrap">
          <a
            href="#iletisim"
            className="group inline-flex items-center gap-2 font-medium transition-all duration-300"
            style={{
              padding: "16px 36px",
              background: "linear-gradient(135deg, #0066CC, #0099ff)",
              color: "#ffffff",
              borderRadius: "100px",
              fontSize: "16px",
              boxShadow: "0 0 40px rgba(0,102,204,0.4), inset 0 1px 0 rgba(255,255,255,0.1)",
            }}
            onMouseEnter={(e) => {
              (e.currentTarget as HTMLAnchorElement).style.transform = "scale(1.05)";
              (e.currentTarget as HTMLAnchorElement).style.boxShadow = "0 0 60px rgba(0,102,204,0.6), inset 0 1px 0 rgba(255,255,255,0.1)";
            }}
            onMouseLeave={(e) => {
              (e.currentTarget as HTMLAnchorElement).style.transform = "scale(1)";
              (e.currentTarget as HTMLAnchorElement).style.boxShadow = "0 0 40px rgba(0,102,204,0.4), inset 0 1px 0 rgba(255,255,255,0.1)";
            }}
          >
            Projenizi Başlatalım
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
              <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" strokeWidth="1.5" strokeLinecap="round" strokeLinejoin="round"/>
            </svg>
          </a>
          <a
            href="#hizmetler"
            className="font-medium transition-all duration-300"
            style={{
              padding: "15px 36px",
              background: "rgba(255,255,255,0.06)",
              color: "rgba(255,255,255,0.85)",
              borderRadius: "100px",
              fontSize: "16px",
              border: "1px solid rgba(255,255,255,0.12)",
              backdropFilter: "blur(10px)",
            }}
            onMouseEnter={(e) => {
              (e.currentTarget as HTMLAnchorElement).style.background = "rgba(255,255,255,0.1)";
              (e.currentTarget as HTMLAnchorElement).style.borderColor = "rgba(0,150,255,0.4)";
            }}
            onMouseLeave={(e) => {
              (e.currentTarget as HTMLAnchorElement).style.background = "rgba(255,255,255,0.06)";
              (e.currentTarget as HTMLAnchorElement).style.borderColor = "rgba(255,255,255,0.12)";
            }}
          >
            Hizmetlerimiz
          </a>
        </div>
      </div>

      {/* Scroll indicator */}
      <div
        className="absolute bottom-10 left-1/2 flex flex-col items-center gap-2"
        style={{ transform: "translateX(-50%)", color: "rgba(255,255,255,0.3)" }}
      >
        <span style={{ fontSize: "10px", letterSpacing: "0.2em", textTransform: "uppercase" }}>Keşfet</span>
        <div
          className="animate-pulse"
          style={{
            width: "1px",
            height: "48px",
            background: "linear-gradient(to bottom, rgba(0,150,255,0.5), transparent)",
          }}
        />
      </div>
    </section>
  );
}
