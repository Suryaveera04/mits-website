import { Link } from "react-router-dom";
import { ArrowRight, Award, BookOpen, Building2, CheckCircle2, Cpu, GraduationCap, Layers, ShieldCheck, Users } from "lucide-react";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import SEO from "@/components/SEO";
import ScrollReveal from "@/components/ScrollReveal";
import { Button } from "@/components/ui/button";
import { CORE_SEO_META, buildCourseSchema } from "@/data/seoMetadata";

const BASE = "https://mits.edu/";

const ENGINEERING_BRANCHES = [
  {
    key: "cse",
    name: "Computer Science & Engineering (CSE)",
    degree: "B.Tech & M.Tech",
    highlight: "NBA Accredited · Core Software, Cloud & Algorithms",
    image: `${BASE}departments/cse.jpg`,
  },
  {
    key: "aiml",
    name: "CSE (Artificial Intelligence & Machine Learning)",
    degree: "B.Tech",
    highlight: "Deep Learning, Neural Networks & AI Engineering",
    image: `${BASE}departments/ai&ml.jpg`,
  },
  {
    key: "ai",
    name: "CSE (Artificial Intelligence)",
    degree: "B.Tech",
    highlight: "Intelligent Systems, Computer Vision & NLP",
    image: `${BASE}departments/ai.jpg`,
  },
  {
    key: "cseds",
    name: "CSE (Data Science)",
    degree: "B.Tech",
    highlight: "Big Data Analytics, Statistical Modelling & ML",
    image: `${BASE}departments/csd.jpg`,
  },
  {
    key: "csecs",
    name: "CSE (Cyber Security)",
    degree: "B.Tech",
    highlight: "Network Defense, Cryptography & Ethical Hacking",
    image: `${BASE}departments/csc.jpg`,
  },
  {
    key: "cst",
    name: "Computer Science & Technology (CST)",
    degree: "B.Tech",
    highlight: "Applied Computing & Full-Stack Systems",
    image: `${BASE}departments/cse.jpg`,
  },
  {
    key: "ece",
    name: "Electronics & Communication Engineering (ECE)",
    degree: "B.Tech & M.Tech",
    highlight: "NBA Accredited · VLSI, Embedded Systems & IoT",
    image: `${BASE}departments/ece.jpg`,
  },
  {
    key: "eee",
    name: "Electrical & Electronics Engineering (EEE)",
    degree: "B.Tech & M.Tech",
    highlight: "NBA Accredited · Smart Grids, EV & Power Systems",
    image: `${BASE}departments/eee.jpg`,
  },
  {
    key: "me",
    name: "Mechanical Engineering (ME)",
    degree: "B.Tech & M.Tech",
    highlight: "NBA Accredited · CAD/CAM, Robotics & Thermal",
    image: `${BASE}departments/mech.jpg`,
  },
  {
    key: "ce",
    name: "Civil Engineering (CE)",
    degree: "B.Tech & M.Tech",
    highlight: "NBA Accredited · Structural Design, BIM & Infra",
    image: `${BASE}departments/civil.jpg`,
  },
];

const seo = CORE_SEO_META.schoolOfEngineering;

const schoolSchema = {
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "MITS School of Engineering B.Tech & M.Tech Programmes",
  "description": seo.description,
  "itemListElement": ENGINEERING_BRANCHES.map((branch, idx) => ({
    "@type": "ListItem",
    "position": idx + 1,
    "item": buildCourseSchema(branch.key, branch.name, branch.highlight),
  })),
};

const SchoolOfEngineering = () => {
  return (
    <div className="min-h-screen bg-[#fafaf7]">
      <SEO
        title={seo.title}
        description={seo.description}
        keywords={seo.keywords}
        canonical="/school-of-engineering"
        jsonLd={schoolSchema}
      />
      <Header />

      <main>
        {/* Hero */}
        <section
          className="relative pt-32 md:pt-44 pb-20 overflow-hidden"
          style={{
            backgroundImage: `url("${BASE}Hero-Section/image-2.jpg")`,
            backgroundSize: "cover",
            backgroundPosition: "center",
          }}
        >
          <div className="absolute inset-0 bg-gradient-to-b from-[#071525]/85 via-[#0f2a44]/75 to-[#071525]/90" />
          <div className="relative z-10 container mx-auto px-4 text-center max-w-4xl">
            <p className="text-[#ffd15c] font-bold tracking-[0.2em] uppercase text-xs sm:text-sm mb-4">
              MITS DEEMED TO BE UNIVERSITY · MADANAPALLE, ANDHRA PRADESH
            </p>
            <h1 className="font-display text-3xl sm:text-5xl md:text-6xl font-bold text-white leading-tight mb-5">
              School of Engineering – Top Engineering College in Andhra Pradesh
            </h1>
            <p className="text-white/90 text-base sm:text-lg max-w-3xl mx-auto leading-relaxed mb-8">
              Offering NBA-accredited B.Tech and M.Tech programmes in Madanapalle, Annamayya District, combining Outcome-Based Education, specialized industry labs, funded R&amp;D, and a 94% placement record.
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Link to="/admissions">
                <Button className="bg-[#b30000] hover:bg-[#900000] text-white font-bold px-7 py-3 rounded-full">
                  Apply for B.Tech Admissions <ArrowRight className="ml-2 w-4 h-4" />
                </Button>
              </Link>
              <Link to="/placements">
                <Button variant="outline" className="border-white text-white bg-white/10 hover:bg-white hover:text-[#0f2a44] font-bold px-7 py-3 rounded-full">
                  View Placement Records
                </Button>
              </Link>
            </div>
          </div>

          <div className="relative z-10 container mx-auto px-4 mt-10">
            <nav aria-label="Breadcrumb">
              <ol className="flex items-center gap-1.5 text-xs sm:text-sm text-white/80">
                <li><Link to="/" className="hover:text-white transition-colors">Home</Link></li>
                <li className="text-white/50">›</li>
                <li><Link to="/academics" className="hover:text-white transition-colors">Academics</Link></li>
                <li className="text-white/50">›</li>
                <li className="text-[#ffd15c] font-semibold">School of Engineering</li>
              </ol>
            </nav>
          </div>
        </section>

        {/* Key Highlights */}
        <section className="py-14 bg-white border-b border-slate-200">
          <div className="container mx-auto px-4">
            <div className="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-5xl mx-auto text-center">
              {[
                { icon: Award, value: "NAAC A+", label: "Deemed University Accreditation" },
                { icon: ShieldCheck, value: "5 Branches", label: "NBA Accredited Engineering" },
                { icon: GraduationCap, value: "94% Rate", label: "200+ Recruiting Companies" },
                { icon: Building2, value: "₹21 LPA", label: "Highest Placement Package" },
              ].map((stat) => (
                <div key={stat.label} className="p-5 rounded-xl bg-slate-50 border border-slate-200/80">
                  <stat.icon className="w-7 h-7 text-[#b30000] mx-auto mb-2" />
                  <div className="font-display text-2xl font-bold text-[#0f2a44]">{stat.value}</div>
                  <div className="text-xs sm:text-sm text-slate-600 mt-1">{stat.label}</div>
                </div>
              ))}
            </div>
          </div>
        </section>

        {/* Engineering Branches Grid */}
        <section className="py-16 md:py-20">
          <div className="container mx-auto px-4 max-w-6xl">
            <ScrollReveal>
              <div className="text-center mb-12">
                <p className="text-[#b30000] font-semibold tracking-widest uppercase text-xs mb-2">
                  B.TECH &amp; M.TECH PROGRAMMES
                </p>
                <h2 className="font-display text-3xl md:text-4xl font-bold text-[#0f2a44] mb-3">
                  Engineering Branches at MITS Madanapalle
                </h2>
                <p className="text-slate-600 max-w-2xl mx-auto text-sm sm:text-base">
                  Explore industry-aligned B.Tech specializations across Computing, AI, Electronics, Electrical, Mechanical and Civil Engineering.
                </p>
              </div>
            </ScrollReveal>

            <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
              {ENGINEERING_BRANCHES.map((branch) => (
                <Link
                  key={branch.key}
                  to={`/department/${branch.key}`}
                  className="group bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col"
                >
                  <div className="h-44 overflow-hidden bg-slate-100">
                    <img
                      src={branch.image}
                      alt={branch.name}
                      loading="lazy"
                      className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    />
                  </div>
                  <div className="p-5 flex-1 flex flex-col justify-between">
                    <div>
                      <span className="inline-block text-[11px] font-bold uppercase tracking-wider text-[#b30000] bg-red-50 px-2.5 py-1 rounded-full mb-2">
                        {branch.degree}
                      </span>
                      <h3 className="font-display text-lg font-bold text-[#0f2a44] group-hover:text-[#b30000] transition-colors mb-2">
                        {branch.name}
                      </h3>
                      <p className="text-sm text-slate-600 leading-relaxed">{branch.highlight}</p>
                    </div>
                    <div className="mt-4 pt-3 border-t border-slate-100 flex items-center text-sm font-semibold text-[#0f2a44] group-hover:text-[#b30000]">
                      Explore Curriculum &amp; Labs <ArrowRight className="ml-1.5 w-4 h-4" />
                    </div>
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </section>

        {/* Why Choose MITS School of Engineering */}
        <section className="py-16 bg-white border-t border-slate-200">
          <div className="container mx-auto px-4 max-w-5xl">
            <h2 className="font-display text-2xl md:text-3xl font-bold text-[#0f2a44] text-center mb-10">
              Why Choose MITS Among Top B.Tech Colleges in AP
            </h2>
            <div className="grid md:grid-cols-2 gap-6">
              {[
                {
                  icon: Cpu,
                  title: "Centres of Excellence & Industry Labs",
                  desc: "Hands-on training in Cloud Computing, AI/ML, IoT, VLSI, Robotics and CAD/CAM labs with industry MoUs.",
                },
                {
                  icon: Users,
                  title: "Experienced Doctoral Faculty",
                  desc: "Ph.D.-qualified faculty from IITs, NITs and premier universities guiding B.Tech research and funded DST/AICTE projects.",
                },
                {
                  icon: BookOpen,
                  title: "Flexible Choice-Based Curriculum",
                  desc: "Outcome-Based Education (OBE) with Honors, Minors, internships and global Stanford UIF and foreign university tie-ups.",
                },
                {
                  icon: Layers,
                  title: "Consistent Placement Record",
                  desc: "Over 5,676+ offers from top recruiters including Google, Microsoft, TCS, Infosys, Cognizant, Wipro and core engineering firms.",
                },
              ].map((item) => (
                <div key={item.title} className="flex gap-4 p-6 rounded-xl bg-slate-50 border border-slate-200/80">
                  <CheckCircle2 className="w-6 h-6 text-[#b30000] shrink-0 mt-0.5" />
                  <div>
                    <h3 className="font-display font-bold text-lg text-[#0f2a44] mb-1">{item.title}</h3>
                    <p className="text-sm text-slate-600 leading-relaxed">{item.desc}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </div>
  );
};

export default SchoolOfEngineering;
