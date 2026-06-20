"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import AnimatedText from "@/components/ui/AnimatedText";

const projects = [
  { title: "E-Ticaret Platformu", category: "Web Geliştirme", color: "#0066CC" },
  { title: "Fintech Mobil App", category: "Yazılım", color: "#1D1D1F" },
  { title: "Restoran Zinciri SEO", category: "SEO & İçerik", color: "#0077ED" },
  { title: "Marka Kimliği", category: "Marka & Strateji", color: "#333333" },
  { title: "SaaS Dashboard", category: "Web Tasarım", color: "#004499" },
];

export default function Portfolio() {
  const sectionRef = useRef<HTMLElement>(null);
  const trackRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (!sectionRef.current || !trackRef.current) return;

    let ctx: ReturnType<typeof gsap.context>;

    const setupScrollTrigger = () => {
      if (ctx) ctx.revert();
      if (!trackRef.current) return;

      const trackWidth = trackRef.current.scrollWidth;
      const viewportWidth = window.innerWidth;
      const moveDistance = trackWidth - viewportWidth + 96;

      ctx = gsap.context(() => {
        gsap.to(trackRef.current, {
          x: -moveDistance,
          ease: "none",
          scrollTrigger: {
            trigger: sectionRef.current,
            start: "top top",
            end: `+=${moveDistance + 400}`,
            scrub: 1,
            pin: true,
            anticipatePin: 1,
          },
        });
      }, sectionRef);
    };

    setupScrollTrigger();

    let resizeTimer: ReturnType<typeof setTimeout>;
    const handleResize = () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(setupScrollTrigger, 200);
    };

    window.addEventListener("resize", handleResize);

    return () => {
      if (ctx) ctx.revert();
      window.removeEventListener("resize", handleResize);
      clearTimeout(resizeTimer);
    };
  }, []);

  return (
    <section id="portfolyo" ref={sectionRef} className="bg-bg-secondary overflow-hidden">
      <div className="max-w-7xl mx-auto px-6 pt-32 pb-16">
        <span className="text-accent text-sm font-medium tracking-widest uppercase">Portföy</span>
        <AnimatedText
          text="Başarı Hikayelerimiz"
          tag="h2"
          className="text-5xl md:text-6xl font-bold text-text-primary mt-4 leading-tight tracking-tight"
        />
      </div>
      <div ref={trackRef} className="flex gap-6 px-6 pb-32 will-change-transform">
        {projects.map((project, i) => (
          <div
            key={i}
            className="group flex-shrink-0 w-[400px] h-[500px] rounded-3xl overflow-hidden cursor-pointer relative"
            style={{ background: project.color }}
          >
            <div className="absolute inset-0 opacity-10" style={{ backgroundImage: "radial-gradient(circle at 2px 2px, white 1px, transparent 0)", backgroundSize: "32px 32px" }} />
            <div className="absolute inset-0 transition-transform duration-700 group-hover:scale-105">
              <div className="absolute inset-0 flex items-center justify-center">
                <span className="text-white/20 text-[120px] font-bold">{i + 1}</span>
              </div>
            </div>
            <div className="absolute bottom-0 left-0 right-0 p-8 bg-gradient-to-t from-black/60 to-transparent">
              <span className="text-white/60 text-sm uppercase tracking-widest">{project.category}</span>
              <h3 className="text-2xl font-bold text-white mt-2">{project.title}</h3>
            </div>
          </div>
        ))}
      </div>
    </section>
  );
}
