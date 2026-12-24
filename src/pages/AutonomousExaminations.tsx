import { useEffect, useMemo, useState } from "react";
import { AnimatePresence, motion } from "framer-motion";
import {
  BookOpen,
  Building2,
  Calendar,
  ChevronLeft,
  ChevronRight,
  ClipboardList,
  ExternalLink,
  FileArchive,
  FileSpreadsheet,
  FileText,
  FolderDown,
  GraduationCap,
  IdCard,
  Mail,
  MapPin,
  Megaphone,
  Phone,
  Search,
  Sparkles,
  X,
  type LucideIcon,
} from "lucide-react";
import { Link } from "react-router-dom";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import SEO from "@/components/SEO";
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from "@/components/ui/collapsible";
import { cn } from "@/lib/utils";
import rawData from "@/data/autonomousExamData.json";

const BASE = "https://mits.edu/";
const PAGE_SIZE = 50;

type AutoExamLink = {
  num: string;
  title: string;
  href: string;
  kind: string;
};

type AutoTabData = {
  id: string;
  heading: string;
  items: AutoExamLink[];
};

type HomeSection =
  | { type: "heading"; text: string }
  | { type: "subheading"; text: string }
  | { type: "paragraph"; text: string }
  | { type: "list"; items: string[] };

const data = rawData as {
  home: HomeSection[];
  tabs: Record<string, AutoTabData>;
  results: {
    heading: string;
    portalUrl: string;
    groups: { title: string; items: AutoExamLink[] }[];
  };
  nadAbc: {
    heading: string;
    sourceUrl: string;
    items: AutoExamLink[];
  };
  contact: {
    heading: string;
    name: string;
    designation: string;
    addressLines: string[];
    phone: string;
    email: string;
  };
};

type SectionKey =
  | "home"
  | "ugc-pro1"
  | "ugc-pro2"
  | "ugc-pro3"
  | "ugc-pro5"
  | "ugc-pro6"
  | "ugc-pro8"
  | "ugc-pro10"
  | "ugc-pro11"
  | "ugc-pro-download1"
  | "pg-pro1"
  | "pg-pro2"
  | "pg-pro3"
  | "pg-pro5"
  | "pg-pro6"
  | "pg-pro9"
  | "pg-pro10"
  | "pg-pro11"
  | "pg-pro-download1"
  | "pg-pro-download2"
  | "pg-pro-download3"
  | "pg-pro-download7"
  | "results"
  | "nad-abc"
  | "contact";

type NavEntry = {
  id: SectionKey;
  label: string;
  icon: LucideIcon;
  count?: number;
};

const UG_MAIN_ITEMS: NavEntry[] = [
  { id: "ugc-pro1", label: "Notifications", icon: Megaphone, count: data.tabs["ugc-pro1"].items.length },
  { id: "ugc-pro2", label: "Circulars", icon: FileText, count: data.tabs["ugc-pro2"].items.length },
  { id: "ugc-pro3", label: "Exam Time Tables", icon: Calendar, count: data.tabs["ugc-pro3"].items.length },
  { id: "ugc-pro5", label: "Academic Syllabus", icon: BookOpen, count: data.tabs["ugc-pro5"].items.length },
  { id: "ugc-pro6", label: "Academic calendars", icon: Calendar, count: data.tabs["ugc-pro6"].items.length },
  { id: "ugc-pro8", label: "Academic Regulations", icon: ClipboardList, count: data.tabs["ugc-pro8"].items.length },
  { id: "ugc-pro10", label: "Formats Downloads (Students)", icon: FileSpreadsheet, count: data.tabs["ugc-pro10"].items.length },
  { id: "ugc-pro11", label: "Formats Downloads (Faculty)", icon: FileSpreadsheet, count: data.tabs["ugc-pro11"].items.length },
];

const UG_DOWNLOAD_ITEMS: NavEntry[] = [
  { id: "ugc-pro-download1", label: "B.Tech Autonomous Question Papers", icon: FolderDown, count: data.tabs["ugc-pro-download1"].items.length },
];

const PG_MAIN_ITEMS: NavEntry[] = [
  { id: "pg-pro1", label: "Notifications", icon: Megaphone, count: data.tabs["pg-pro1"].items.length },
  { id: "pg-pro2", label: "Circulars", icon: FileText, count: data.tabs["pg-pro2"].items.length },
  { id: "pg-pro3", label: "Exam Time Tables", icon: Calendar, count: data.tabs["pg-pro3"].items.length },
  { id: "pg-pro5", label: "Academic Syllabus", icon: BookOpen, count: data.tabs["pg-pro5"].items.length },
  { id: "pg-pro6", label: "Academic Calendars", icon: Calendar, count: data.tabs["pg-pro6"].items.length },
  { id: "pg-pro9", label: "Academic Regulations", icon: ClipboardList, count: data.tabs["pg-pro9"].items.length },
  { id: "pg-pro10", label: "Formats Downloads (Students)", icon: FileSpreadsheet, count: data.tabs["pg-pro10"].items.length },
  { id: "pg-pro11", label: "Formats Downloads (Faculty)", icon: FileSpreadsheet, count: data.tabs["pg-pro11"].items.length },
];

const PG_DOWNLOAD_ITEMS: NavEntry[] = [
  { id: "pg-pro-download1", label: "MBA Question Papers", icon: FolderDown, count: data.tabs["pg-pro-download1"].items.length },
  { id: "pg-pro-download2", label: "MCA Question Papers", icon: FolderDown, count: data.tabs["pg-pro-download2"].items.length },
  { id: "pg-pro-download3", label: "Direct 2nd Year MCA Question Papers", icon: FolderDown, count: data.tabs["pg-pro-download3"].items.length },
  { id: "pg-pro-download7", label: "M.Tech Question Papers", icon: FolderDown, count: data.tabs["pg-pro-download7"].items.length },
];

const ALL_LIST_META: Record<string, { icon: LucideIcon; subtitle: string }> = {
  "ugc-pro1": { icon: Megaphone, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro2": { icon: FileText, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro3": { icon: Calendar, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro5": { icon: BookOpen, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro6": { icon: Calendar, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro8": { icon: ClipboardList, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro10": { icon: FileSpreadsheet, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro11": { icon: FileSpreadsheet, subtitle: "UG Programmes • Autonomous Examinations" },
  "ugc-pro-download1": { icon: FolderDown, subtitle: "UG Programmes • Downloads" },
  "pg-pro1": { icon: Megaphone, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro2": { icon: FileText, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro3": { icon: Calendar, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro5": { icon: BookOpen, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro6": { icon: Calendar, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro9": { icon: ClipboardList, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro10": { icon: FileSpreadsheet, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro11": { icon: FileSpreadsheet, subtitle: "PG Programmes • Autonomous Examinations" },
  "pg-pro-download1": { icon: FolderDown, subtitle: "PG Programmes • Downloads" },
  "pg-pro-download2": { icon: FolderDown, subtitle: "PG Programmes • Downloads" },
  "pg-pro-download3": { icon: FolderDown, subtitle: "PG Programmes • Downloads" },
  "pg-pro-download7": { icon: FolderDown, subtitle: "PG Programmes • Downloads" },
};

const kindIcon = (k?: string) => {
  switch (k) {
    case "xlsx":
      return FileSpreadsheet;
    case "rar":
      return FileArchive;
    case "link":
      return ExternalLink;
    default:
      return FileText;
  }
};

const safeHref = (href: string) => href.trim().replace(/"+$/, "");

const SectionHead = ({ icon: Icon, title, subtitle }: { icon: LucideIcon; title: string; subtitle?: string }) => (
  <div className="mb-6 md:mb-8">
    <div className="flex items-center gap-3 mb-2">
      <span className="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-gradient-to-br from-primary to-primary/70 text-primary-foreground flex items-center justify-center shadow-md shrink-0">
        <Icon className="w-5 h-5" />
      </span>
      <h2 className="font-display text-2xl md:text-3xl font-bold text-foreground">{title}</h2>
    </div>
    {subtitle && <p className="text-sm md:text-base text-muted-foreground ml-14 !text-left text-left">{subtitle}</p>}
  </div>
);

const DocumentList = ({ items }: { items: AutoExamLink[] }) => {
  const [query, setQuery] = useState("");
  const [page, setPage] = useState(1);
  const [showAll, setShowAll] = useState(false);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    if (!q) return items;
    return items.filter(
      (i) => i.title.toLowerCase().includes(q) || i.num.toLowerCase().includes(q),
    );
  }, [items, query]);

  useEffect(() => {
    setPage(1);
  }, [query, items]);

  const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
  const safePage = Math.min(page, totalPages);
  const visible = showAll
    ? filtered
    : filtered.slice((safePage - 1) * PAGE_SIZE, safePage * PAGE_SIZE);

  return (
    <div className="space-y-4">
      {/* Search + Count Bar */}
      {items.length > 8 && (
        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl border border-border bg-card shadow-sm">
          <div className="relative flex-1 max-w-md">
            <Search className="w-4 h-4 text-muted-foreground absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="text"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Search notifications, regulation, semester..."
              className="w-full pl-9 pr-8 py-2 text-sm rounded-lg border border-input bg-background text-foreground focus:outline-none focus:ring-2 focus:ring-primary/40"
            />
            {query && (
              <button
                type="button"
                onClick={() => setQuery("")}
                aria-label="Clear search"
                className="absolute right-2.5 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
              >
                <X className="w-4 h-4" />
              </button>
            )}
          </div>
          <div className="flex items-center gap-3 text-xs sm:text-sm text-muted-foreground shrink-0">
            <span>
              Showing <strong className="text-foreground">{visible.length}</strong> of{" "}
              <strong className="text-foreground">{filtered.length}</strong>
              {query ? ` (total ${items.length})` : ""}
            </span>
            {filtered.length > PAGE_SIZE && (
              <button
                type="button"
                onClick={() => setShowAll((prev) => !prev)}
                className="px-2.5 py-1 rounded-md border border-border bg-muted/60 hover:bg-primary/10 hover:text-primary font-semibold text-xs transition-colors"
              >
                {showAll ? "Paginate (50/page)" : "Show All"}
              </button>
            )}
          </div>
        </div>
      )}

      {/* Items */}
      {!filtered.length ? (
        <div className="text-center py-12 text-muted-foreground bg-muted/30 rounded-xl border border-dashed">
          No items match your search.
        </div>
      ) : (
        <ul className="divide-y divide-border rounded-xl border border-border bg-card shadow-sm overflow-hidden">
          {visible.map((it, idx) => {
            const Icon = kindIcon(it.kind);
            const displayNum = it.num.replace(/\.$/, "");
            return (
              <li key={`${it.href}-${it.num}-${idx}`} className="group">
                <a
                  href={safeHref(it.href)}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-start gap-4 p-4 md:p-5 hover:bg-primary/5 transition-colors"
                >
                  {displayNum && (
                    <span className="shrink-0 min-w-10 h-9 px-2 rounded-lg bg-primary/10 text-primary font-display font-semibold flex items-center justify-center text-sm">
                      {displayNum}
                    </span>
                  )}
                  <div className="flex-1 min-w-0">
                    <p className="text-sm md:text-base font-medium text-foreground group-hover:text-primary transition-colors leading-snug !text-left text-left">
                      {it.title}
                    </p>
                    <p className="text-xs sm:text-sm text-muted-foreground mt-1 uppercase tracking-wider !text-left text-left">
                      {it.kind === "link" ? "External link" : `${it.kind.toUpperCase()} document`}
                    </p>
                  </div>
                  <span className="shrink-0 w-10 h-10 rounded-lg bg-muted group-hover:bg-primary group-hover:text-primary-foreground text-muted-foreground flex items-center justify-center transition-all">
                    <Icon className="w-4 h-4" />
                  </span>
                </a>
              </li>
            );
          })}
        </ul>
      )}

      {/* Pagination Bar */}
      {!showAll && totalPages > 1 && (
        <div className="flex items-center justify-between gap-3 pt-2">
          <button
            type="button"
            disabled={safePage <= 1}
            onClick={() => {
              setPage((p) => Math.max(1, p - 1));
              window.scrollTo({ top: 240, behavior: "smooth" });
            }}
            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-border bg-card text-sm font-medium text-foreground hover:bg-primary/5 hover:text-primary disabled:opacity-40 disabled:pointer-events-none transition-colors"
          >
            <ChevronLeft className="w-4 h-4" /> Previous
          </button>
          <span className="text-xs sm:text-sm text-muted-foreground font-medium">
            Page <strong className="text-foreground">{safePage}</strong> of{" "}
            <strong className="text-foreground">{totalPages}</strong>
          </span>
          <button
            type="button"
            disabled={safePage >= totalPages}
            onClick={() => {
              setPage((p) => Math.min(totalPages, p + 1));
              window.scrollTo({ top: 240, behavior: "smooth" });
            }}
            className="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-border bg-card text-sm font-medium text-foreground hover:bg-primary/5 hover:text-primary disabled:opacity-40 disabled:pointer-events-none transition-colors"
          >
            Next <ChevronRight className="w-4 h-4" />
          </button>
        </div>
      )}
    </div>
  );
};

export default function AutonomousExaminations() {
  const [active, setActive] = useState<SectionKey>("home");
  const [mobileNavOpen, setMobileNavOpen] = useState(false);
  const [ugOpen, setUgOpen] = useState(true);
  const [ugDownloadsOpen, setUgDownloadsOpen] = useState(false);
  const [pgOpen, setPgOpen] = useState(false);
  const [pgDownloadsOpen, setPgDownloadsOpen] = useState(false);

  useEffect(() => {
    const hash = window.location.hash.replace("#", "");
    if (!hash) return;
    if (hash === "tab-1" || hash === "home") setActive("home");
    else if (hash === "tab-3" || hash === "nad-abc") setActive("nad-abc");
    else if (hash === "tab-4" || hash === "results") setActive("results");
    else if (hash === "tab-7" || hash === "contact") setActive("contact");
    else if (data.tabs[hash]) {
      setActive(hash as SectionKey);
      if (hash.startsWith("ugc-")) {
        setUgOpen(true);
        if (hash.includes("download")) setUgDownloadsOpen(true);
      } else if (hash.startsWith("pg-")) {
        setPgOpen(true);
        if (hash.includes("download")) setPgDownloadsOpen(true);
      }
    }
  }, []);

  const selectSection = (id: SectionKey) => {
    setActive(id);
    setMobileNavOpen(false);
    window.scrollTo({ top: 200, behavior: "smooth" });
  };

  const renderSidebarButton = (item: NavEntry, compact = false) => {
    const Icon = item.icon;
    const isSelected = active === item.id;
    return (
      <li key={item.id}>
        <button
          onClick={() => selectSection(item.id)}
          className={cn(
            "w-full flex items-center gap-2.5 rounded-lg transition-all group text-left",
            compact ? "px-2.5 py-2 text-xs font-medium" : "px-3 py-2.5 text-sm",
            isSelected
              ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
              : "text-foreground hover:bg-muted",
          )}
        >
          <Icon
            className={cn(
              "w-4 h-4 shrink-0",
              isSelected ? "" : "text-muted-foreground group-hover:text-primary",
            )}
          />
          <span className="flex-1 text-left leading-snug">{item.label}</span>
          {typeof item.count === "number" && (
            <span
              className={cn(
                "px-1.5 py-0.5 rounded-full text-[11px] font-semibold leading-none shrink-0",
                isSelected
                  ? "bg-white/20 text-white"
                  : "bg-muted text-muted-foreground",
              )}
            >
              {item.count}
            </span>
          )}
          {isSelected && <ChevronRight className="w-3.5 h-3.5 shrink-0" />}
        </button>
      </li>
    );
  };

  const activeTab = data.tabs[active];
  const activeMeta = ALL_LIST_META[active];

  return (
    <div className="min-h-screen flex flex-col bg-[#fafaf7]">
      <Header />
      <SEO
        title="Autonomous Examinations | MITS Madanapalle"
        description="UGC Autonomous Examinations portal of Madanapalle Institute of Technology & Science: UG/PG notifications, circulars, exam time tables, syllabi, calendars, regulations, formats, question papers, results, and UGC NAD/ABC."
        canonical="/examinations/autonomous"
      />

      <main className="flex-1">
        {/* HERO — Standard Site Hero */}
        <section
          className="relative pt-32 md:pt-44 pb-20 overflow-hidden"
          style={{
            backgroundImage: `url("${BASE}Hero-Section/image-5.jpg")`,
            backgroundSize: "cover",
            backgroundPosition: "center",
          }}
        >
          <div className="absolute inset-0 bg-black/25 bg-gradient-to-b from-black/20 via-transparent to-black/35" />
          <div className="relative z-10 w-full max-w-[96%] mx-auto px-4 text-center">
            <p className="text-[#ffd15c] font-bold tracking-[0.25em] uppercase text-xs sm:text-sm mb-3 drop-shadow-sm inline-flex items-center justify-center gap-2">
              <Sparkles className="w-4 h-4 text-[#ffd15c]" />
              Academics • Examinations
            </p>
            <h1 className="font-display text-3xl md:text-5xl font-bold mb-4 tracking-tight !text-white text-white leading-tight max-w-4xl mx-auto drop-shadow-md">
              Autonomous Examinations
            </h1>
            <p className="text-white/90 text-sm md:text-base max-w-3xl mx-auto drop-shadow-sm font-medium">
              UGC Autonomous Examination Portal — Madanapalle Institute of Technology &amp; Science
            </p>
          </div>
          <nav aria-label="Breadcrumb" className="absolute bottom-4 left-6 z-10">
            <ol className="flex items-center gap-1.5 text-xs sm:text-sm text-white/80">
              <li>
                <Link to="/" className="text-white/70 hover:text-white transition-colors">
                  Home
                </Link>
              </li>
              <li className="text-white/50">›</li>
              <li>
                <Link to="/academics" className="text-white/70 hover:text-white transition-colors">
                  Academics
                </Link>
              </li>
              <li className="text-white/50">›</li>
              <li>
                <Link to="/examinations" className="text-white/70 hover:text-white transition-colors">
                  Examinations
                </Link>
              </li>
              <li className="text-white/50">›</li>
              <li className="text-[#ffd15c] font-semibold">Autonomous</li>
            </ol>
          </nav>
        </section>

        {/* MOBILE NAV TRIGGER */}
        <div className="sticky top-16 z-30 bg-background/90 backdrop-blur-md border-b border-border lg:hidden">
          <div className="w-full max-w-[96%] mx-auto px-2 sm:px-4 py-3 flex items-center justify-between">
            <button
              onClick={() => setMobileNavOpen((o) => !o)}
              className="shrink-0 inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-border bg-card text-sm font-medium"
            >
              <ClipboardList className="w-4 h-4" /> Sections
            </button>
            <Link
              to="/examinations"
              className="text-xs font-semibold text-primary hover:underline"
            >
              Switch to University →
            </Link>
          </div>
        </div>

        {/* FULL-WIDTH BODY (Same University Examinations Sidebar Layout) */}
        <div className="w-full max-w-[96%] mx-auto px-2 sm:px-4 md:px-6 py-8 md:py-12">
          <div className="grid lg:grid-cols-[300px_1fr] gap-8">
            {/* SIDEBAR */}
            <aside className={cn("lg:block", mobileNavOpen ? "block" : "hidden")}>
              <div className="lg:sticky lg:top-28 space-y-5">
                <div className="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                  <ul className="space-y-1 p-2">
                    {/* Home */}
                    {renderSidebarButton({ id: "home", label: "Home", icon: Building2 })}

                    {/* UG Programmes */}
                    <li>
                      <Collapsible open={ugOpen} onOpenChange={setUgOpen}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                          <span className="font-semibold text-left">UG Programmes</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", ugOpen && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-1">
                          <ul className="space-y-1 pl-2">
                            {UG_MAIN_ITEMS.map((item) => renderSidebarButton(item))}
                            {/* UG Downloads Nested */}
                            <li>
                              <Collapsible open={ugDownloadsOpen} onOpenChange={setUgDownloadsOpen}>
                                <CollapsibleTrigger className="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                                  <span className="flex items-center gap-2.5">
                                    <FolderDown className="w-4 h-4 text-muted-foreground shrink-0" />
                                    <span className="font-medium">Downloads</span>
                                  </span>
                                  <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground shrink-0", ugDownloadsOpen && "rotate-90")} />
                                </CollapsibleTrigger>
                                <CollapsibleContent className="pt-1">
                                  <ul className="space-y-1 pl-3 border-l-2 border-primary/20 ml-3">
                                    {UG_DOWNLOAD_ITEMS.map((item) => renderSidebarButton(item, true))}
                                  </ul>
                                </CollapsibleContent>
                              </Collapsible>
                            </li>
                          </ul>
                        </CollapsibleContent>
                      </Collapsible>
                    </li>

                    {/* PG Programmes */}
                    <li>
                      <Collapsible open={pgOpen} onOpenChange={setPgOpen}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                          <span className="font-semibold text-left">PG Programmes</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", pgOpen && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-1">
                          <ul className="space-y-1 pl-2">
                            {PG_MAIN_ITEMS.map((item) => renderSidebarButton(item))}
                            {/* PG Downloads Nested */}
                            <li>
                              <Collapsible open={pgDownloadsOpen} onOpenChange={setPgDownloadsOpen}>
                                <CollapsibleTrigger className="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                                  <span className="flex items-center gap-2.5">
                                    <FolderDown className="w-4 h-4 text-muted-foreground shrink-0" />
                                    <span className="font-medium">Downloads</span>
                                  </span>
                                  <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground shrink-0", pgDownloadsOpen && "rotate-90")} />
                                </CollapsibleTrigger>
                                <CollapsibleContent className="pt-1">
                                  <ul className="space-y-1 pl-3 border-l-2 border-primary/20 ml-3">
                                    {PG_DOWNLOAD_ITEMS.map((item) => renderSidebarButton(item, true))}
                                  </ul>
                                </CollapsibleContent>
                              </Collapsible>
                            </li>
                          </ul>
                        </CollapsibleContent>
                      </Collapsible>
                    </li>

                    {/* Results */}
                    {renderSidebarButton({ id: "results", label: "Results", icon: GraduationCap })}

                    {/* UGC NAD/ABC */}
                    {renderSidebarButton({ id: "nad-abc", label: "UGC NAD/ABC", icon: IdCard })}
                  </ul>
                </div>

                {/* Separate Contact Us card (same as University Examinations) */}
                <div className="rounded-2xl border border-border bg-card shadow-sm overflow-hidden p-2">
                  <ul className="space-y-1">
                    {renderSidebarButton({ id: "contact", label: "Contact Us", icon: Phone })}
                  </ul>
                </div>
              </div>
            </aside>

            {/* MAIN CONTENT */}
            <section className="min-w-0">
              <AnimatePresence mode="wait">
                <motion.div
                  key={active}
                  initial={{ opacity: 0, y: 8 }}
                  animate={{ opacity: 1, y: 0 }}
                  exit={{ opacity: 0 }}
                  transition={{ duration: 0.2 }}
                >
                  {/* HOME */}
                  {active === "home" && (
                    <div className="space-y-6">
                      <SectionHead
                        icon={Building2}
                        title="What is Autonomy?"
                        subtitle="UGC Autonomous Examination Portal"
                      />
                      {(() => {
                        const blocks: React.ReactNode[] = [];
                        let i = 0;
                        while (i < data.home.length) {
                          const s = data.home[i];
                          if (s.type === "heading") {
                            const title = s.text;
                            const inner: HomeSection[] = [];
                            i++;
                            while (i < data.home.length && data.home[i].type !== "heading") {
                              inner.push(data.home[i]);
                              i++;
                            }
                            blocks.push(
                              <div
                                key={title}
                                className="rounded-2xl border border-border bg-card p-6 md:p-8 shadow-sm space-y-4"
                              >
                                <h3 className="font-display text-xl md:text-2xl font-bold text-[#0f2a44]">
                                  {title}
                                </h3>
                                {inner.map((part, idx) => {
                                  if (part.type === "paragraph") {
                                    return (
                                      <p
                                        key={idx}
                                        className="text-sm md:text-base text-slate-700 leading-relaxed text-justify"
                                      >
                                        {part.text}
                                      </p>
                                    );
                                  }
                                  if (part.type === "subheading") {
                                    return (
                                      <h4
                                        key={idx}
                                        className="font-display text-base md:text-lg font-semibold text-[#b31317] pt-2"
                                      >
                                        {part.text}
                                      </h4>
                                    );
                                  }
                                  if (part.type === "list") {
                                    return (
                                      <ul key={idx} className="grid gap-2.5">
                                        {part.items.map((li, liIdx) => (
                                          <li
                                            key={liIdx}
                                            className="flex gap-3 p-3.5 rounded-lg border border-border bg-muted/20 hover:border-primary/40 transition-colors"
                                          >
                                            <span className="shrink-0 w-6 h-6 rounded-full bg-primary/10 text-primary text-xs font-bold flex items-center justify-center mt-0.5">
                                              {liIdx + 1}
                                            </span>
                                            <p className="text-sm md:text-base text-foreground leading-relaxed text-justify">
                                              {li}
                                            </p>
                                          </li>
                                        ))}
                                      </ul>
                                    );
                                  }
                                  return null;
                                })}
                              </div>,
                            );
                          } else {
                            i++;
                          }
                        }
                        return blocks;
                      })()}
                    </div>
                  )}

                  {/* ALL 21 UG/PG LIST TABS */}
                  {activeTab && activeMeta && (
                    <>
                      <SectionHead
                        icon={activeMeta.icon}
                        title={activeTab.heading}
                        subtitle={activeMeta.subtitle}
                      />
                      <DocumentList items={activeTab.items} />
                    </>
                  )}

                  {/* RESULTS */}
                  {active === "results" && (
                    <div className="space-y-8">
                      <SectionHead
                        icon={GraduationCap}
                        title={data.results.heading}
                        subtitle="Official Autonomous Examination Results"
                      />
                      {data.results.groups.map((grp) => (
                        <div key={grp.title} className="space-y-3">
                          <h3 className="font-display text-xl font-bold text-[#0f2a44] flex items-center gap-2">
                            <span className="w-2 h-6 rounded-full bg-primary inline-block" />
                            {grp.title}
                          </h3>
                          <DocumentList items={grp.items} />
                        </div>
                      ))}
                    </div>
                  )}

                  {/* UGC NAD / ABC */}
                  {active === "nad-abc" && (
                    <div className="space-y-6">
                      <SectionHead
                        icon={IdCard}
                        title={data.nadAbc.heading}
                        subtitle="UGC NAD / ABC"
                      />
                      <DocumentList items={data.nadAbc.items} />
                    </div>
                  )}

                  {/* CONTACT US */}
                  {active === "contact" && (
                    <div>
                      <SectionHead
                        icon={Phone}
                        title={data.contact.heading}
                        subtitle={data.contact.designation}
                      />
                      <div className="rounded-2xl overflow-hidden border border-border shadow-lg bg-gradient-to-br from-card to-card/60">
                        <div className="bg-gradient-to-r from-[#0f2a44] via-[#163a5f] to-[#0f2a44] !text-white text-white p-6 border-b border-amber-400/20">
                          <p className="text-xs uppercase tracking-widest text-[#ffd15c] font-bold !text-left text-left">
                            {data.contact.designation}
                          </p>
                          <h3 className="font-display text-2xl md:text-3xl font-bold mt-1 !text-[#ffd15c] text-[#ffd15c]">
                            {data.contact.name}
                          </h3>
                          <p className="!text-white/90 text-white/90 text-sm !text-left text-left">
                            {data.contact.designation}
                          </p>
                        </div>
                        <div className="p-6 space-y-4">
                          <div className="flex gap-3">
                            <MapPin className="w-5 h-5 text-primary shrink-0 mt-0.5" />
                            <div className="text-sm text-foreground space-y-0.5 !text-left text-left">
                              {data.contact.addressLines.map((line, i) => (
                                <p key={i} className="!text-left text-left">
                                  {line}
                                </p>
                              ))}
                            </div>
                          </div>
                          <div className="flex gap-3 items-center">
                            <Phone className="w-5 h-5 text-primary shrink-0" />
                            <p className="text-sm text-foreground !text-left text-left">
                              <span className="font-semibold">Phone: </span>
                              {data.contact.phone}
                            </p>
                          </div>
                          <div className="flex gap-3 items-center">
                            <Mail className="w-5 h-5 text-primary shrink-0" />
                            <p className="text-sm text-foreground !text-left text-left">
                              <span className="font-semibold">Email: </span>
                              <a
                                href={`mailto:${data.contact.email}`}
                                className="text-primary hover:underline font-medium"
                              >
                                {data.contact.email}
                              </a>
                            </p>
                          </div>
                        </div>
                      </div>
                    </div>
                  )}
                </motion.div>
              </AnimatePresence>
            </section>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
}
