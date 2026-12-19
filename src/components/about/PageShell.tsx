import { ReactNode } from "react";
import { Link, useLocation } from "react-router-dom";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import SEO from "@/components/SEO";

interface Props {
  eyebrow?: string;
  title: string;
  intro?: string;
  children: ReactNode;
  bannerImage?: string;
}

const BASE = "https://mits.edu/";

const PageShell = ({ eyebrow = "About", title, intro, children, bannerImage }: Props) => {
  const { pathname } = useLocation();
  const cleanIntro = (intro || `${title} at Madanapalle Institute of Technology & Science (MITS), Andhra Pradesh.`)
    .replace(/\s+/g, " ")
    .trim();
  const seoDesc = cleanIntro.length > 155 ? `${cleanIntro.slice(0, 152).trim()}...` : cleanIntro;

  const splitTitle = (text: string) => {
    const words = text.trim().split(/\s+/);
    if (words.length <= 1) {
      return <span className="text-white">{text}</span>;
    }
    const splitIndex = Math.ceil(words.length / 2);
    const firstHalf = words.slice(0, splitIndex).join(" ");
    const secondHalf = words.slice(splitIndex).join(" ");
    return (
      <>
        <span className="text-white">{firstHalf}</span>{" "}
        <span className="text-[#ffd15c]">{secondHalf}</span>
      </>
    );
  };

  return (
    <div className="min-h-screen flex flex-col bg-background">
      <SEO
        title={`${title} | MITS Madanapalle`}
        description={seoDesc}
        canonical={pathname}
      />
      <Header />
      <main className="flex-1">
        {/* Hero banner */}
        <section
          className="relative pt-32 md:pt-44 pb-24 overflow-hidden"
          style={{
            backgroundImage: `url("${bannerImage || `${BASE}Hero-Section/image-5.jpg`}")`,
            backgroundSize: "cover",
            backgroundPosition: "center",
          }}
        >
          <div className="absolute inset-0 bg-gradient-to-b from-black/5 via-black/10 to-black/25" />
          <div className="relative z-10 container mx-auto px-4 text-center">
            {eyebrow && (
              <p className="text-[#ffb300] font-bold tracking-[0.2em] uppercase text-sm sm:text-sm mb-4">
                {eyebrow}
              </p>
            )}
            <h1
              className="font-display text-4xl md:text-6xl font-bold mb-5"
              style={{ fontFamily: "var(--font-display)" }}
            >
              {splitTitle(title)}
            </h1>
            {intro && (
              <p className="text-white/80 text-sm sm:text-base md:text-lg max-w-3xl mx-auto leading-relaxed mt-4">
                {intro}
              </p>
            )}
          </div>
          <div className="absolute bottom-4 left-6 z-10">
            <nav aria-label="Breadcrumb">
              <ol className="flex items-center gap-1.5 text-sm text-white/80">
                <li><Link to="/" className="text-white/70 hover:text-white transition-colors">Home</Link></li>
                <li className="text-white/50">›</li>
                <li><Link to="/about" className="text-white/70 hover:text-white transition-colors">About</Link></li>
                <li className="text-white/50">›</li>
                <li className="text-[#ffd15c] font-semibold">{title}</li>
              </ol>
            </nav>
          </div>
        </section>

        <div className="container mx-auto px-4 py-12 md:py-16">
          {children}

          <section className="mt-14 pt-8 border-t border-border/70">
            <h2 className="font-display text-lg md:text-xl font-bold text-[#0f2a44] mb-2">
              University Governance &amp; Statutory Portals at MITS Madanapalle
            </h2>
            <p className="text-sm text-muted-foreground leading-relaxed mb-4">
              Madanapalle Institute of Technology &amp; Science (MITS), a NAAC A+ accredited and UGC-recognised Deemed to be University in Andhra Pradesh, upholds transparent academic and administrative governance across its statutory councils, boards of studies, academic leadership, and mandatory disclosures.
            </p>
            <div className="flex flex-wrap gap-2">
              {[
                { label: "About MITS", to: "/about" },
                { label: "Institutional Leadership", to: "/about/leadership" },
                { label: "Academic Leadership", to: "/about/academic-leadership" },
                { label: "Deans", to: "/about/deans" },
                { label: "Department Heads", to: "/about/department-heads" },
                { label: "Academic Council", to: "/about/academic-council" },
                { label: "Executive Council", to: "/about/executive-council" },
                { label: "Board of Studies", to: "/about/bos" },
                { label: "Organogram", to: "/about/organogram" },
                { label: "Mandatory Disclosures", to: "/about/mandatory-disclosures" },
                { label: "Public Self Disclosures", to: "/public-self-disclosures" },
              ].map((item) => (
                <Link
                  key={item.to}
                  to={item.to}
                  className="text-xs font-semibold px-3 py-1.5 rounded-full bg-secondary/5 border border-border text-[#0f2a44] hover:border-[#b30000] hover:text-[#b30000] transition-colors"
                >
                  {item.label}
                </Link>
              ))}
            </div>
          </section>
        </div>
      </main>
      <Footer />
    </div>
  );
};

export { BASE };
export default PageShell;
