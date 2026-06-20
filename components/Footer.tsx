export default function Footer() {
  const companyLinks = [
    { label: "Hakkımızda", href: "#hakkimizda" },
    { label: "Portföy", href: "#portfolyo" },
    { label: "Ekip", href: "#ekip" },
    { label: "İletişim", href: "#iletisim" },
  ];

  return (
    <footer className="bg-bg-dark py-16">
      <div className="max-w-7xl mx-auto px-6">
        <div className="h-px w-full mb-12" style={{ background: "linear-gradient(to right, transparent, #333, transparent)" }} />
        <div className="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
          <div className="md:col-span-2">
            <div className="text-2xl font-bold text-white mb-3">Cania<span className="text-accent">.</span></div>
            <p className="text-white/40 leading-relaxed max-w-xs">Dijital dünyada markanızı büyütmek için stratejik çözümler sunuyoruz.</p>
          </div>
          <div>
            <h4 className="text-white/60 text-sm font-medium uppercase tracking-widest mb-4">Hizmetler</h4>
            <ul className="space-y-2">
              {["Web Tasarım", "SEO", "Sosyal Medya", "Yazılım", "Pazarlama"].map((s) => (
                <li key={s}><a href="#hizmetler" className="text-white/40 hover:text-white transition-colors text-sm">{s}</a></li>
              ))}
            </ul>
          </div>
          <div>
            <h4 className="text-white/60 text-sm font-medium uppercase tracking-widest mb-4">Şirket</h4>
            <ul className="space-y-2">
              {companyLinks.map((item) => (
                <li key={item.label}>
                  <a href={item.href} className="text-white/40 hover:text-white transition-colors text-sm">
                    {item.label}
                  </a>
                </li>
              ))}
            </ul>
          </div>
        </div>
        <div className="flex flex-col md:flex-row items-center justify-between gap-4 pt-8 border-t border-white/5">
          <p className="text-white/30 text-sm">© {new Date().getFullYear()} Cania Digital. Tüm hakları saklıdır.</p>
          <div className="flex items-center gap-4">
            {["LinkedIn", "Instagram", "Twitter"].map((social) => (
              <a key={social} href="#" className="text-white/30 hover:text-white text-sm transition-colors">{social}</a>
            ))}
          </div>
        </div>
      </div>
    </footer>
  );
}
