"use client";

import { useEffect, useRef, useState } from "react";
import { ScrollTrigger } from "@/lib/gsap";

const stats = [
  { value: 150, suffix: "+", label: "Tamamlanan Proje" },
  { value: 8, suffix: "+", label: "Yıl Deneyim" },
  { value: 50, suffix: "+", label: "Mutlu Müşteri" },
  { value: 98, suffix: "%", label: "Müşteri Memnuniyeti" },
];

function useCountUp(target: number, duration: number, triggered: boolean) {
  const [count, setCount] = useState(0);

  useEffect(() => {
    if (!triggered) return;
    const start = performance.now();
    const tick = (now: number) => {
      const elapsed = now - start;
      const progress = Math.min(elapsed / (duration * 1000), 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      setCount(Math.round(eased * target));
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }, [triggered, target, duration]);

  return count;
}

function StatItem({ value, suffix, label }: (typeof stats)[0]) {
  const [triggered, setTriggered] = useState(false);
  const ref = useRef<HTMLDivElement>(null);
  const count = useCountUp(value, 1.5, triggered);

  useEffect(() => {
    if (!ref.current) return;
    const trigger = ScrollTrigger.create({
      trigger: ref.current,
      start: "top 80%",
      onEnter: () => setTriggered(true),
      once: true,
    });
    return () => trigger.kill();
  }, []);

  return (
    <div ref={ref} className="text-center">
      <div className="text-6xl md:text-7xl font-bold text-white">
        {count}<span className="text-accent">{suffix}</span>
      </div>
      <div className="text-text-secondary mt-3 text-lg">{label}</div>
    </div>
  );
}

export default function Stats() {
  return (
    <section className="py-32 bg-bg-dark">
      <div className="max-w-7xl mx-auto px-6">
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-16">
          {stats.map((stat, i) => (
            <StatItem key={i} {...stat} />
          ))}
        </div>
      </div>
    </section>
  );
}
