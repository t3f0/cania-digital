"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import AnimatedText from "@/components/ui/AnimatedText";

export default function Contact() {
  const sectionRef = useRef<HTMLElement>(null);
  const fieldsRef = useRef<HTMLDivElement[]>([]);

  useEffect(() => {
    if (!sectionRef.current) return;

    const ctx = gsap.context(() => {
      fieldsRef.current.forEach((el, i) => {
        gsap.fromTo(
          el,
          { y: 40, opacity: 0 },
          {
            y: 0,
            opacity: 1,
            duration: 0.7,
            delay: i * 0.1,
            ease: "cubic-bezier(0.76, 0, 0.24, 1)",
            scrollTrigger: {
              trigger: el,
              start: "top 88%",
              toggleActions: "play none none none",
            },
          }
        );
      });
    }, sectionRef);

    return () => ctx.revert();
  }, []);

  const addRef = (el: HTMLDivElement | null, i: number) => {
    if (el) fieldsRef.current[i] = el;
  };

  return (
    <section id="iletisim" ref={sectionRef} className="py-32 bg-bg-primary">
      <div className="max-w-7xl mx-auto px-6">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24">
          <div>
            <span className="text-accent text-sm font-medium tracking-widest uppercase">İletişim</span>
            <AnimatedText
              text="Projenizi Birlikte Hayata Geçirelim"
              tag="h2"
              className="text-4xl md:text-5xl font-bold text-text-primary mt-4 mb-8 leading-tight tracking-tight"
            />
            <p className="text-text-secondary text-lg leading-relaxed mb-10">
              Dijital dönüşüm yolculuğunuzda size en iyi desteği sunmak için buradayız. Hemen iletişime geçin, 24 saat içinde geri dönelim.
            </p>
            <div className="space-y-6">
              {[
                { icon: "✉", label: "E-posta", value: "merhaba@caniadigital.com" },
                { icon: "✆", label: "Telefon", value: "+90 (212) 555 0100" },
                { icon: "⌖", label: "Adres", value: "Levent, İstanbul" },
              ].map((item, i) => (
                <div key={i} className="flex items-start gap-4">
                  <div className="w-10 h-10 rounded-full bg-bg-secondary flex items-center justify-center text-accent flex-shrink-0">{item.icon}</div>
                  <div>
                    <div className="text-sm text-text-secondary">{item.label}</div>
                    <div className="font-medium text-text-primary">{item.value}</div>
                  </div>
                </div>
              ))}
            </div>
          </div>
          <div className="space-y-4">
            {[
              { label: "Ad Soyad", type: "text", placeholder: "Adınız Soyadınız" },
              { label: "E-posta", type: "email", placeholder: "eposta@ornek.com" },
              { label: "Telefon", type: "tel", placeholder: "+90 555 000 0000" },
            ].map((field, i) => (
              <div key={i} ref={(el) => addRef(el as HTMLDivElement, i)}>
                <label className="block text-sm font-medium text-text-primary mb-2">{field.label}</label>
                <input
                  type={field.type}
                  placeholder={field.placeholder}
                  className="w-full px-4 py-3.5 rounded-xl border border-border bg-bg-secondary text-text-primary placeholder:text-text-secondary focus:outline-none focus:border-accent focus:ring-2 transition-all duration-200"
                />
              </div>
            ))}
            <div ref={(el) => addRef(el as HTMLDivElement, 3)}>
              <label className="block text-sm font-medium text-text-primary mb-2">Mesajınız</label>
              <textarea
                rows={4}
                placeholder="Projeniz hakkında kısaca bilgi verin..."
                className="w-full px-4 py-3.5 rounded-xl border border-border bg-bg-secondary text-text-primary placeholder:text-text-secondary focus:outline-none focus:border-accent focus:ring-2 transition-all duration-200 resize-none"
              />
            </div>
            <div ref={(el) => addRef(el as HTMLDivElement, 4)}>
              <button
                type="button"
                className="relative w-full py-4 rounded-xl bg-accent text-white font-medium overflow-hidden transition-all duration-300 hover:bg-accent-hover"
              >
                <span className="relative z-10">Mesajı Gönder</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
