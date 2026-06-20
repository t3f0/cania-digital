"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import AnimatedText from "@/components/ui/AnimatedText";

const services = [
  { icon: "◈", title: "Web Tasarım & Geliştirme", desc: "Modern, hızlı ve dönüştüren web siteleri tasarlıyor ve geliştiriyoruz." },
  { icon: "◎", title: "SEO & İçerik Stratejisi", desc: "Organik trafiğinizi artırmak için veri odaklı SEO stratejileri uyguluyoruz." },
  { icon: "◉", title: "Sosyal Medya Yönetimi", desc: "Markanızı sosyal medyada güçlü ve tutarlı bir ses ile temsil ediyoruz." },
  { icon: "⬡", title: "Yazılım Geliştirme", desc: "İşinizi büyüten özel yazılım çözümleri ve uygulamalar geliştiriyoruz." },
  { icon: "◐", title: "Dijital Pazarlama", desc: "Google Ads, Meta Ads ve e-posta pazarlama ile hedef kitlenize ulaşıyoruz." },
  { icon: "◑", title: "Marka & Strateji", desc: "Markanızın sesini, görünümünü ve konumlanmasını stratejik olarak şekillendiriyoruz." },
];

export default function Services() {
  const sectionRef = useRef<HTMLElement>(null);
  const cardsRef = useRef<HTMLDivElement[]>([]);

  useEffect(() => {
    if (!sectionRef.current) return;

    const ctx = gsap.context(() => {
      cardsRef.current.forEach((card, i) => {
        const fromLeft = i % 2 === 0;
        gsap.fromTo(
          card,
          { x: fromLeft ? -60 : 60, opacity: 0 },
          {
            x: 0,
            opacity: 1,
            duration: 0.9,
            ease: "cubic-bezier(0.76, 0, 0.24, 1)",
            delay: (i % 3) * 0.1,
            scrollTrigger: {
              trigger: card,
              start: "top 85%",
              toggleActions: "play none none none",
            },
          }
        );
      });
    }, sectionRef);

    return () => ctx.revert();
  }, []);

  return (
    <section id="hizmetler" ref={sectionRef} className="py-32 bg-bg-secondary">
      <div className="max-w-7xl mx-auto px-6">
        <div className="text-center mb-20">
          <span className="text-accent text-sm font-medium tracking-widest uppercase">Ne Yapıyoruz</span>
          <AnimatedText
            text="Dijital Başarı İçin Tüm Araçlar"
            tag="h2"
            className="text-5xl md:text-6xl font-bold text-text-primary mt-4 leading-tight tracking-tight"
          />
        </div>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {services.map((service, i) => (
            <div
              key={i}
              ref={(el) => { if (el) cardsRef.current[i] = el; }}
              className="group p-8 bg-white rounded-2xl border border-border hover:-translate-y-2 hover:shadow-xl transition-all duration-500"
            >
              <div className="text-3xl mb-6 text-accent">{service.icon}</div>
              <h3 className="text-xl font-semibold text-text-primary mb-3">{service.title}</h3>
              <p className="text-text-secondary leading-relaxed">{service.desc}</p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
