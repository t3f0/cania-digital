"use client";

import { useEffect, useRef } from "react";
import { gsap } from "@/lib/gsap";
import AnimatedText from "@/components/ui/AnimatedText";

const team = [
  { name: "Ahmet Yılmaz", role: "CEO & Kurucu", bio: "10+ yıl dijital strateji deneyimi. Markaları dijitalde büyütme tutkusu.", initials: "AY" },
  { name: "Elif Kaya", role: "Kreatif Direktör", bio: "Ödüllü tasarımcı. Kullanıcı deneyimi ve marka kimliği uzmanı.", initials: "EK" },
  { name: "Mert Demir", role: "Teknik Direktör", bio: "Full-stack geliştirici. Ölçeklenebilir ve hızlı sistemler inşa eder.", initials: "MD" },
  { name: "Selin Arslan", role: "Pazarlama Direktörü", bio: "Veri odaklı pazarlama stratejisi ve büyüme uzmanı.", initials: "SA" },
];

export default function Team() {
  const sectionRef = useRef<HTMLElement>(null);
  const cardsRef = useRef<HTMLDivElement[]>([]);

  useEffect(() => {
    if (!sectionRef.current) return;

    const ctx = gsap.context(() => {
      cardsRef.current.forEach((card, i) => {
        gsap.fromTo(
          card,
          { y: -80, opacity: 0 },
          {
            y: 0,
            opacity: 1,
            duration: 0.9,
            delay: i * 0.12,
            ease: "cubic-bezier(0.76, 0, 0.24, 1)",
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
    <section id="ekip" ref={sectionRef} className="py-32 bg-bg-primary">
      <div className="max-w-7xl mx-auto px-6">
        <div className="text-center mb-20">
          <span className="text-accent text-sm font-medium tracking-widest uppercase">Ekibimiz</span>
          <AnimatedText
            text="Sizi Büyüten İnsanlar"
            tag="h2"
            className="text-5xl md:text-6xl font-bold text-text-primary mt-4 leading-tight tracking-tight"
          />
        </div>
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          {team.map((member, i) => (
            <div
              key={i}
              ref={(el) => { if (el) cardsRef.current[i] = el; }}
              className="group h-[360px]"
              style={{ perspective: "1200px" }}
            >
              <div
                className="relative w-full h-full transition-transform duration-700 ease-in-out"
                style={{ transformStyle: "preserve-3d" }}
                onMouseEnter={(e) => { (e.currentTarget as HTMLDivElement).style.transform = "rotateY(180deg)"; }}
                onMouseLeave={(e) => { (e.currentTarget as HTMLDivElement).style.transform = "rotateY(0deg)"; }}
              >
                <div className="absolute inset-0 rounded-2xl bg-bg-secondary flex flex-col items-center justify-center p-6 border border-border" style={{ backfaceVisibility: "hidden" }}>
                  <div className="w-24 h-24 rounded-full bg-gradient-to-br from-accent to-bg-dark flex items-center justify-center text-white text-2xl font-bold mb-4">
                    {member.initials}
                  </div>
                  <h3 className="text-xl font-semibold text-text-primary">{member.name}</h3>
                  <p className="text-accent text-sm mt-1">{member.role}</p>
                </div>
                <div className="absolute inset-0 rounded-2xl bg-bg-dark flex flex-col items-center justify-center p-6 text-center" style={{ backfaceVisibility: "hidden", transform: "rotateY(180deg)" }}>
                  <p className="text-white/80 leading-relaxed mb-6">{member.bio}</p>
                  <div className="flex items-center gap-3">
                    <div className="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-white text-sm hover:bg-accent transition-colors cursor-pointer">in</div>
                  </div>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
