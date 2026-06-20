"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import AnimatedText from "@/components/ui/AnimatedText";

const stats = [
  { value: "8+", label: "Yıl Deneyim" },
  { value: "150+", label: "Tamamlanan Proje" },
  { value: "50+", label: "Mutlu Müşteri" },
];

export default function About() {
  const sectionRef = useRef<HTMLElement>(null);
  const imageRef = useRef<HTMLDivElement>(null);
  const linesRef = useRef<HTMLDivElement[]>([]);

  useEffect(() => {
    if (!sectionRef.current) return;

    const ctx = gsap.context(() => {
      gsap.to(imageRef.current, {
        y: -80,
        ease: "none",
        scrollTrigger: {
          trigger: sectionRef.current,
          start: "top bottom",
          end: "bottom top",
          scrub: true,
        },
      });

      linesRef.current.forEach((line, i) => {
        gsap.fromTo(
          line,
          { clipPath: "inset(0 0 100% 0)", y: 20 },
          {
            clipPath: "inset(0 0 0% 0)",
            y: 0,
            duration: 0.9,
            delay: i * 0.15,
            ease: "cubic-bezier(0.76, 0, 0.24, 1)",
            scrollTrigger: {
              trigger: line,
              start: "top 88%",
              toggleActions: "play none none none",
            },
          }
        );
      });
    }, sectionRef);

    return () => ctx.revert();
  }, []);

  return (
    <section id="hakkimizda" ref={sectionRef} className="py-32 bg-bg-primary overflow-hidden">
      <div className="max-w-7xl mx-auto px-6">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
          <div>
            <span className="text-accent text-sm font-medium tracking-widest uppercase">Hakkımızda</span>
            <AnimatedText
              text="Markanızı Dijitalde Büyütüyoruz"
              tag="h2"
              className="text-4xl md:text-5xl font-bold text-text-primary mt-4 mb-8 leading-tight tracking-tight"
            />
            {[
              "Cania Digital olarak 2016'dan bu yana işletmelerin dijital dönüşümüne öncülük ediyoruz. Web tasarımdan yazılıma, SEO'dan sosyal medyaya kadar tüm dijital ihtiyaçlarınızı tek çatı altında karşılıyoruz.",
              "Müşteri odaklı yaklaşımımız ve ölçülebilir sonuçlara olan bağlılığımızla, her projede beklentilerin ötesine geçmeyi hedefliyoruz. Stratejik düşünce ve yaratıcı uygulama bir arada.",
            ].map((text, i) => (
              <div key={i} ref={(el) => { if (el) linesRef.current[i] = el; }} className="mb-5">
                <p className="text-text-secondary text-lg leading-relaxed">{text}</p>
              </div>
            ))}
            <div className="grid grid-cols-3 gap-8 mt-12 pt-12 border-t border-border">
              {stats.map((stat, i) => (
                <div key={i}>
                  <div className="text-4xl font-bold text-text-primary">{stat.value}</div>
                  <div className="text-sm text-text-secondary mt-1">{stat.label}</div>
                </div>
              ))}
            </div>
          </div>
          <div className="relative">
            <div
              ref={imageRef}
              className="relative h-[600px] rounded-3xl overflow-hidden"
              style={{ background: "linear-gradient(135deg, #0066CC 0%, #1D1D1F 100%)" }}
            >
              <div className="absolute inset-0 opacity-10" style={{ backgroundImage: "radial-gradient(circle at 2px 2px, white 1px, transparent 0)", backgroundSize: "40px 40px" }} />
              <div className="absolute inset-0 flex items-center justify-center">
                <span className="text-white/30 text-9xl font-bold">C</span>
              </div>
            </div>
            <div className="absolute -bottom-6 -left-6 bg-white rounded-2xl p-5 shadow-xl border border-border">
              <div className="text-3xl font-bold text-accent">%98</div>
              <div className="text-sm text-text-secondary">Müşteri Memnuniyeti</div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
