import { useState, useMemo, useEffect } from "react";
import { motion, AnimatePresence } from "framer-motion";
import {
  FileText, Download, Calendar, ClipboardList, BookOpen, FolderDown,
  Megaphone, GraduationCap, IdCard, Phone, Mail, MapPin,
  ChevronRight, Building2, ShieldCheck, ExternalLink, FileSpreadsheet,
  FileArchive, Sparkles, Clock, Users,
  type LucideIcon,
} from "lucide-react";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import SEO from "@/components/SEO";
import { Link } from "react-router-dom";
import { Button } from "@/components/ui/button";

const BASE = "https://mits.edu/";
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from "@/components/ui/collapsible";
import { cn } from "@/lib/utils";
import {
  ugNotifications, ugMidTermTimetables, ugModelLabTimetables, ugPracticalSecTimetables, ugTheoryEndTimetables, ugEndSemTimetables,
  ugFacultyFormats, ugStudentFormats, ugDownloads, ugCirculars,
  pgNotifications, pgCirculars, pgMidTermTimetables, pgModelLabTimetables, pgPracticalSecTimetables, pgTheoryEndTimetables, pgEndSemTimetables,
  pgFacultyFormats, pgStudentFormats, pgDownloads,
  examResults, ugResults, pgResults, apaarAbc, examinationCommittee,
  coeOffice, coeResponsibilities, type ExamLink,
} from "@/data/examData";

type SectionKey =
  | "overview" | "ug-notif" | "ug-circulars" | "ug-timetables" | "ug-mid" | "ug-end"
  | "ug-fac" | "ug-stu" | "ug-down"
  | "pg-notif" | "pg-circulars" | "pg-timetables" | "pg-mid" | "pg-end" | "pg-fac" | "pg-stu" | "pg-down"
  | "phd-notif" | "phd-circulars" | "phd-timetables" | "phd-fac" | "phd-stu" | "phd-down"
  | "results" | "apaar" | "committee" | "contact";

type TimetableCategory = "mid-term" | "model-lab" | "practical-sec-end" | "theory-end";

const TIMETABLE_OPTIONS: { id: TimetableCategory; label: string; icon: LucideIcon }[] = [
  { id: "mid-term", label: "Mid Term Test", icon: Calendar },
  { id: "model-lab", label: "Model Lab Test", icon: Sparkles },
  { id: "practical-sec-end", label: "Practical\\SEC End Semester", icon: FileSpreadsheet },
  { id: "theory-end", label: "Theory End Semester", icon: ClipboardList },
];

const NAV: { id: SectionKey; label: string; icon: LucideIcon; group: string }[] = [
  { id: "overview",      label: "Home",                     icon: Building2,     group: "Office of CoE" },
  { id: "ug-notif",      label: "Notifications",            icon: Megaphone,     group: "Office of CoE" },
  { id: "ug-circulars",  label: "Circulars",                icon: FileText,      group: "Office of CoE" },
  { id: "ug-timetables", label: "Time Tables",              icon: Calendar,      group: "Office of CoE" },
  { id: "ug-fac",        label: "Formats — Faculty",        icon: FileSpreadsheet, group: "Office of CoE" },
  { id: "ug-stu",        label: "Formats — Students",       icon: FileSpreadsheet, group: "Office of CoE" },
  { id: "ug-down",       label: "Downloads",                icon: FolderDown,    group: "Office of CoE" },
  { id: "pg-notif",      label: "Notifications",            icon: Megaphone,     group: "Office of CoE" },
  { id: "pg-circulars",  label: "Circulars",                icon: FileText,      group: "Office of CoE" },
  { id: "pg-timetables", label: "Time Tables",              icon: Calendar,      group: "Office of CoE" },
  { id: "pg-fac",        label: "Formats — Faculty",        icon: FileSpreadsheet, group: "Office of CoE" },
  { id: "pg-stu",        label: "Formats — Students",       icon: FileSpreadsheet, group: "Office of CoE" },
  { id: "pg-down",       label: "Downloads",                icon: FolderDown,    group: "Office of CoE" },
  { id: "phd-notif",      label: "Notifications",            icon: Megaphone,     group: "Office of CoE" },
  { id: "phd-circulars",  label: "Circulars",                icon: FileText,      group: "Office of CoE" },
  { id: "phd-timetables", label: "Time Tables",              icon: Calendar,      group: "Office of CoE" },
  { id: "phd-fac",        label: "Formats — Faculty",        icon: FileSpreadsheet, group: "Office of CoE" },
  { id: "phd-stu",        label: "Formats — Students",       icon: FileSpreadsheet, group: "Office of CoE" },
  { id: "phd-down",       label: "Downloads",                icon: FolderDown,    group: "Office of CoE" },
  { id: "results",       label: "Results",                  icon: GraduationCap, group: "Results & Records" },
  { id: "apaar",         label: "APAAR / ABC",              icon: IdCard,        group: "Results & Records" },
  { id: "committee",     label: "Committee",                icon: Users,         group: "Results & Records" },
  { id: "contact",       label: "Contact Us",               icon: Phone,         group: "Office of CoE" },
];

const kindIcon = (k?: ExamLink["kind"]) => {
  switch (k) {
    case "doc": return FileText;
    case "xlsx": return FileSpreadsheet;
    case "rar": return FileArchive;
    case "link": return ExternalLink;
    default: return FileText;
  }
};

/* ---------------- Notification list card ---------------- */
const NotificationList = ({ items, query, emptyMessage = "No items are available right now." }: { items: ExamLink[]; query: string; emptyMessage?: string }) => {
  const filtered = useMemo(
    () => items.filter((i) => i.title.toLowerCase().includes(query.toLowerCase())),
    [items, query],
  );

  if (!items.length) {
    return <EmptyState message={emptyMessage} />;
  }
  if (!filtered.length) {
    return (
      <div className="text-center py-12 text-muted-foreground bg-muted/30 rounded-xl border border-dashed">
        No items match your search.
      </div>
    );
  }
  return (
    <ul className="divide-y divide-border rounded-xl border border-border bg-card shadow-sm overflow-hidden">
      {filtered.map((it, i) => {
        const Icon = kindIcon(it.kind);
        return (
          <motion.li
            key={it.href + i}
            initial={{ opacity: 0, x: -8 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ delay: i * 0.02 }}
            className="group"
          >
            <a
              href={it.href}
              target="_blank"
              rel="noopener noreferrer"
              className="flex items-start gap-4 p-4 md:p-5 hover:bg-primary/5 transition-colors"
            >
              {typeof it.no === "number" && (
                <span className="shrink-0 w-9 h-9 rounded-lg bg-primary/10 text-primary font-display font-semibold flex items-center justify-center text-sm">
                  {it.no}
                </span>
              )}
              <div className="flex-1 min-w-0">
                <p className="text-sm md:text-base font-medium text-foreground group-hover:text-primary transition-colors leading-snug">
                  {it.title}
                </p>
                <p className="text-sm text-muted-foreground mt-1 uppercase tracking-wider">
                  {it.kind === "link" ? "External link" : `${(it.kind || "pdf").toUpperCase()} document`}
                </p>
              </div>
              <span className="shrink-0 w-10 h-10 rounded-lg bg-muted group-hover:bg-primary group-hover:text-primary-foreground text-muted-foreground flex items-center justify-center transition-all">
                <Icon className="w-4 h-4" />
              </span>
            </a>
          </motion.li>
        );
      })}
    </ul>
  );
};

const SectionHead = ({ icon: Icon, title, subtitle }: { icon: LucideIcon; title: string; subtitle?: string }) => (
  <div className="mb-6 md:mb-8">
    <div className="flex items-center gap-3 mb-2">
      <span className="w-10 h-10 md:w-11 md:h-11 rounded-xl bg-gradient-to-br from-primary to-primary/70 text-primary-foreground flex items-center justify-center shadow-md">
        <Icon className="w-5 h-5" />
      </span>
      <h2 className="font-display text-2xl md:text-3xl font-bold text-foreground">{title}</h2>
    </div>
    {subtitle && <p className="text-sm md:text-base text-muted-foreground ml-14">{subtitle}</p>}
  </div>
);

/* ---------------- Page ---------------- */
const Examinations = () => {
  const [active, setActive] = useState<SectionKey>("overview");
  const query = "";
  const [mobileNavOpen, setMobileNavOpen] = useState(false);
  const [ugOpen, setUgOpen] = useState(false);
  const [pgOpen, setPgOpen] = useState(false);
  const [phdOpen, setPhdOpen] = useState(false);
  const [phdTimetableTab, setPhdTimetableTab] = useState<TimetableCategory>("mid-term");
  const [phdTimetableMenuOpen, setPhdTimetableMenuOpen] = useState(false);
  const [ugTimetableTab, setUgTimetableTab] = useState<TimetableCategory>("mid-term");
  const [pgTimetableTab, setPgTimetableTab] = useState<TimetableCategory>("mid-term");
  const [ugTimetableMenuOpen, setUgTimetableMenuOpen] = useState(false);
  const [pgTimetableMenuOpen, setPgTimetableMenuOpen] = useState(false);
  const [pgDownloadsOpen, setPgDownloadsOpen] = useState({ mba: false, mca: false, mtech: false });

  useEffect(() => {
    if (location.hash) {
      const k = location.hash.slice(1);
      if (k === "ug-timetables" || k === "ug-mid" || k === "ug-end" || k === "ug-model-lab" || k === "ug-practical-sec" || k === "ug-theory-end") {
        setActive("ug-timetables");
        setUgOpen(true);
        setUgTimetableMenuOpen(true);
        if (k === "ug-model-lab") setUgTimetableTab("model-lab");
        else if (k === "ug-practical-sec") setUgTimetableTab("practical-sec-end");
        else if (k === "ug-theory-end" || k === "ug-end") setUgTimetableTab("theory-end");
        else setUgTimetableTab("mid-term");
      } else if (k === "pg-timetables" || k === "pg-mid" || k === "pg-end" || k === "pg-model-lab" || k === "pg-practical-sec" || k === "pg-theory-end") {
        setActive("pg-timetables");
        setPgOpen(true);
        setPgTimetableMenuOpen(true);
        if (k === "pg-model-lab") setPgTimetableTab("model-lab");
        else if (k === "pg-practical-sec") setPgTimetableTab("practical-sec-end");
        else if (k === "pg-theory-end" || k === "pg-end") setPgTimetableTab("theory-end");
        else setPgTimetableTab("mid-term");
      } else if (k === "phd-timetables" || k === "phd-mid" || k === "phd-end" || k === "phd-model-lab" || k === "phd-practical-sec" || k === "phd-theory-end") {
        setActive("phd-timetables");
        setPhdOpen(true);
        setPhdTimetableMenuOpen(true);
        if (k === "phd-model-lab") setPhdTimetableTab("model-lab");
        else if (k === "phd-practical-sec") setPhdTimetableTab("practical-sec-end");
        else if (k === "phd-theory-end" || k === "phd-end") setPhdTimetableTab("theory-end");
        else setPhdTimetableTab("mid-term");
      } else if (k.startsWith("phd-")) {
        setActive(k as SectionKey);
        setPhdOpen(true);
      } else if (k === "committee" || k === "tab-9") {
        setActive("committee");
      } else if (NAV.some((n) => n.id === (k as SectionKey))) {
        setActive(k as SectionKey);
        if (k.startsWith("ug-")) setUgOpen(true);
        if (k.startsWith("pg-")) setPgOpen(true);
      }
    }
  }, []);

  const ugItemCounts = useMemo<Record<TimetableCategory, number>>(() => ({
    "mid-term": ugMidTermTimetables.length,
    "model-lab": ugModelLabTimetables.length,
    "practical-sec-end": ugPracticalSecTimetables.length,
    "theory-end": ugTheoryEndTimetables.length,
  }), []);

  const pgItemCounts = useMemo<Record<TimetableCategory, number>>(() => ({
    "mid-term": pgMidTermTimetables.length,
    "model-lab": pgModelLabTimetables.length,
    "practical-sec-end": pgPracticalSecTimetables.length,
    "theory-end": pgTheoryEndTimetables.length,
  }), []);

  const grouped = useMemo(() => {
    const map: Record<string, typeof NAV> = {};
    NAV.forEach((n) => { (map[n.group] ||= []).push(n); });
    return map;
  }, []);

  const officeItems = grouped["Office of CoE"] ?? [];
  const resultsItems = grouped["Results & Records"] ?? [];
  const homeItem = officeItems.find((item) => item.id === "overview");
  const contactItem = officeItems.find((item) => item.id === "contact");
  const ugItems = officeItems.filter((item) => item.id.startsWith("ug-"));
  const pgItems = officeItems.filter((item) => item.id.startsWith("pg-"));
  const phdItems = officeItems.filter((item) => item.id.startsWith("phd-"));

  const pgDownloadsGroups = useMemo(() => {
    const mba = pgDownloads.filter((item) => {
      const t = item.title.toLowerCase();
      return t.includes("mba") || t.includes("m.b.a");
    });
    const mca = pgDownloads.filter((item) => {
      const t = item.title.toLowerCase();
      return t.includes("mca") || t.includes("m.c.a");
    });
    const mtech = pgDownloads.filter((item) => {
      const t = item.title.toLowerCase();
      return t.includes("m.tech") || t.includes("mtech");
    });

    return {
      mba,
      mca,
      mtech,
    };
  }, []);

  return (
    <div className="min-h-screen flex flex-col">
      <Header />
      <SEO
        title="Examinations & Controller of Exams | MITS Madanapalle"
        description="Check MITS Madanapalle university exam notifications, UG/PG timetables, results, circulars, APAAR/ABC portal and examination guidelines."
        canonical="/examinations"
      />
      <main className="flex-1">
        {/* HERO */}
        <section className="relative pt-28 md:pt-36 pb-20 md:pb-28 overflow-hidden">
          <div className="absolute inset-0">
            <img
              src={`${BASE}Hero-Section/image-5.jpg`}
              alt="Office of Controller of Examinations"
              className="w-full h-full object-cover"
            />
            <div className="absolute inset-0 bg-gradient-to-r from-[#0f2a44]/95 via-[#0f2a44]/85 to-[#800000]/80" />
          </div>
          <div className="relative z-10 container mx-auto px-4">
            <div className="max-w-4xl mx-auto text-center">
              <motion.p
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.5 }}
                className="text-[#ffb300] font-semibold tracking-[0.2em] uppercase text-xs sm:text-sm mb-4 inline-flex items-center justify-center gap-2"
              >
                <Sparkles className="w-4 h-4 text-[#ffb300]" /> Office of CoE • Examinations
              </motion.p>
              <motion.h1
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.5, delay: 0.1 }}
                className="font-display text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white tracking-tight mb-4 leading-tight"
              >
                Office of <span className="text-[#ffd15c]">Controller of Examinations</span>
              </motion.h1>
              <motion.p
                initial={{ opacity: 0, y: 15 }}
                animate={{ opacity: 1, y: 0 }}
                transition={{ duration: 0.5, delay: 0.2 }}
                className="text-white/85 text-sm sm:text-base md:text-lg max-w-2xl mx-auto leading-relaxed"
              >
                Ensuring integrity, transparency, and academic excellence across all university evaluations and certifications.
              </motion.p>
            </div>
          </div>
          <div className="absolute bottom-4 left-6 z-10">
            <nav aria-label="Breadcrumb">
              <ol className="flex items-center gap-1.5 text-xs sm:text-sm text-white/90">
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
                <li className="text-[#ffd15c] font-semibold">Examinations</li>
              </ol>
            </nav>
          </div>
        </section>

        {/* SEARCH + MOBILE NAV TRIGGER */}
        <div className="sticky top-16 z-30 bg-background/90 backdrop-blur-md border-b border-border">
          <div className="container mx-auto px-4 py-3 flex items-center">
            <button
              onClick={() => setMobileNavOpen((o) => !o)}
              className="lg:hidden shrink-0 inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-border bg-card text-sm font-medium"
            >
              <ClipboardList className="w-4 h-4" /> Sections
            </button>
          </div>
        </div>

        <div className="container mx-auto px-4 py-8 md:py-12">
          <div className="grid lg:grid-cols-[280px_1fr] gap-8">
            {/* SIDEBAR */}
            <aside className={cn("lg:block", mobileNavOpen ? "block" : "hidden")}>
              <div className="lg:sticky lg:top-32 space-y-6">
                <div className="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                  <ul className="space-y-1 p-2">
                    {homeItem && (
                      <li key={homeItem.id}>
                        <button
                          onClick={() => { setActive(homeItem.id); setMobileNavOpen(false); window.scrollTo({ top: 200, behavior: "smooth" }); }}
                          className={cn(
                            "w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                            active === homeItem.id
                              ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                              : "text-foreground hover:bg-muted",
                          )}
                        >
                          <homeItem.icon className={cn("w-4 h-4 shrink-0", active === homeItem.id ? "" : "text-muted-foreground group-hover:text-primary")} />
                          <span className="flex-1 text-left truncate">{homeItem.label}</span>
                          {active === homeItem.id && <ChevronRight className="w-4 h-4" />}
                        </button>
                      </li>
                    )}
                    <li>
                      <Collapsible open={ugOpen} onOpenChange={setUgOpen}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                          <span className="font-medium text-left">UG Programmes</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", ugOpen && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-1">
                          <ul className="space-y-1 pl-2">
                            {ugItems.filter((item) => item.id !== "overview" && item.id !== "contact").map((n) => {
                              if (n.id === "ug-timetables") {
                                const isTtActive = active === "ug-timetables" || active === "ug-mid" || active === "ug-end";
                                const isExpanded = ugTimetableMenuOpen || isTtActive;
                                return (
                                  <li key={n.id} className="space-y-1">
                                    <button
                                      onClick={() => {
                                        setActive("ug-timetables");
                                        setUgTimetableMenuOpen((prev) => (isTtActive ? !prev : true));
                                        setMobileNavOpen(false);
                                        window.scrollTo({ top: 200, behavior: "smooth" });
                                      }}
                                      className={cn(
                                        "w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                                        isTtActive
                                          ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                                          : "text-foreground hover:bg-muted"
                                      )}
                                    >
                                      <div className="flex items-center gap-3 truncate">
                                        <n.icon className={cn("w-4 h-4 shrink-0", isTtActive ? "" : "text-muted-foreground group-hover:text-primary")} />
                                        <span className="flex-1 text-left truncate">{n.label}</span>
                                      </div>
                                      <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground shrink-0", isExpanded && "rotate-90", isTtActive && "text-primary-foreground")} />
                                    </button>

                                    {isExpanded && (
                                      <ul className="pl-3.5 space-y-1 border-l-2 border-primary/25 ml-3 pt-1 pb-0.5">
                                        {TIMETABLE_OPTIONS.map((sub) => {
                                          const isSubActive = isTtActive && ugTimetableTab === sub.id;
                                          return (
                                            <li key={sub.id}>
                                              <button
                                                onClick={() => {
                                                  setActive("ug-timetables");
                                                  setUgTimetableTab(sub.id);
                                                  setMobileNavOpen(false);
                                                  window.scrollTo({ top: 200, behavior: "smooth" });
                                                }}
                                                className={cn(
                                                  "w-full flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs font-medium transition-all text-left",
                                                  isSubActive
                                                    ? "bg-primary/10 text-primary font-semibold"
                                                    : "text-muted-foreground hover:text-foreground hover:bg-muted/60"
                                                )}
                                              >
                                                <span className={cn("w-1.5 h-1.5 rounded-full shrink-0", isSubActive ? "bg-primary" : "bg-muted-foreground/40")} />
                                                <span className="truncate">{sub.label}</span>
                                              </button>
                                            </li>
                                          );
                                        })}
                                      </ul>
                                    )}
                                  </li>
                                );
                              }

                              return (
                                <li key={n.id}>
                                  <button
                                    onClick={() => { setActive(n.id); setMobileNavOpen(false); window.scrollTo({ top: 200, behavior: "smooth" }); }}
                                    className={cn(
                                      "w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                                      active === n.id
                                        ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                                        : "text-foreground hover:bg-muted",
                                    )}
                                  >
                                    <n.icon className={cn("w-4 h-4 shrink-0", active === n.id ? "" : "text-muted-foreground group-hover:text-primary")} />
                                    <span className="flex-1 text-left truncate">{n.label}</span>
                                    {active === n.id && <ChevronRight className="w-4 h-4" />}
                                  </button>
                                </li>
                              );
                            })}
                          </ul>
                        </CollapsibleContent>
                      </Collapsible>
                    </li>
                    <li>
                      <Collapsible open={pgOpen} onOpenChange={setPgOpen}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                          <span className="font-medium text-left">PG Programmes</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", pgOpen && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-1">
                          <ul className="space-y-1 pl-2">
                            {pgItems.map((n) => {
                              if (n.id === "pg-timetables") {
                                const isTtActive = active === "pg-timetables" || active === "pg-mid" || active === "pg-end";
                                const isExpanded = pgTimetableMenuOpen || isTtActive;
                                return (
                                  <li key={n.id} className="space-y-1">
                                    <button
                                      onClick={() => {
                                        setActive("pg-timetables");
                                        setPgTimetableMenuOpen((prev) => (isTtActive ? !prev : true));
                                        setMobileNavOpen(false);
                                        window.scrollTo({ top: 200, behavior: "smooth" });
                                      }}
                                      className={cn(
                                        "w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                                        isTtActive
                                          ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                                          : "text-foreground hover:bg-muted"
                                      )}
                                    >
                                      <div className="flex items-center gap-3 truncate">
                                        <n.icon className={cn("w-4 h-4 shrink-0", isTtActive ? "" : "text-muted-foreground group-hover:text-primary")} />
                                        <span className="flex-1 text-left truncate">{n.label}</span>
                                      </div>
                                      <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground shrink-0", isExpanded && "rotate-90", isTtActive && "text-primary-foreground")} />
                                    </button>

                                    {isExpanded && (
                                      <ul className="pl-3.5 space-y-1 border-l-2 border-primary/25 ml-3 pt-1 pb-0.5">
                                        {TIMETABLE_OPTIONS.map((sub) => {
                                          const isSubActive = isTtActive && pgTimetableTab === sub.id;
                                          return (
                                            <li key={sub.id}>
                                              <button
                                                onClick={() => {
                                                  setActive("pg-timetables");
                                                  setPgTimetableTab(sub.id);
                                                  setMobileNavOpen(false);
                                                  window.scrollTo({ top: 200, behavior: "smooth" });
                                                }}
                                                className={cn(
                                                  "w-full flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs font-medium transition-all text-left",
                                                  isSubActive
                                                    ? "bg-primary/10 text-primary font-semibold"
                                                    : "text-muted-foreground hover:text-foreground hover:bg-muted/60"
                                                )}
                                              >
                                                <span className={cn("w-1.5 h-1.5 rounded-full shrink-0", isSubActive ? "bg-primary" : "bg-muted-foreground/40")} />
                                                <span className="truncate">{sub.label}</span>
                                              </button>
                                            </li>
                                          );
                                        })}
                                      </ul>
                                    )}
                                  </li>
                                );
                              }

                              return (
                                <li key={n.id}>
                                  <button
                                    onClick={() => { setActive(n.id); setMobileNavOpen(false); window.scrollTo({ top: 200, behavior: "smooth" }); }}
                                    className={cn(
                                      "w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                                      active === n.id
                                        ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                                        : "text-foreground hover:bg-muted",
                                    )}
                                  >
                                    <n.icon className={cn("w-4 h-4 shrink-0", active === n.id ? "" : "text-muted-foreground group-hover:text-primary")} />
                                    <span className="flex-1 text-left truncate">{n.label}</span>
                                    {active === n.id && <ChevronRight className="w-4 h-4" />}
                                  </button>
                                </li>
                              );
                            })}
                          </ul>
                        </CollapsibleContent>
                      </Collapsible>
                    </li>
                    <li>
                      <Collapsible open={phdOpen} onOpenChange={setPhdOpen}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-foreground hover:bg-muted">
                          <span className="font-medium text-left">Ph.D Programmes</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", phdOpen && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-1">
                          <ul className="space-y-1 pl-2">
                            {phdItems.map((n) => {
                              if (n.id === "phd-timetables") {
                                const isTtActive = active === "phd-timetables";
                                const isExpanded = phdTimetableMenuOpen || isTtActive;
                                return (
                                  <li key={n.id} className="space-y-1">
                                    <button
                                      onClick={() => {
                                        setActive("phd-timetables");
                                        setPhdTimetableMenuOpen((prev) => (isTtActive ? !prev : true));
                                        setMobileNavOpen(false);
                                        window.scrollTo({ top: 200, behavior: "smooth" });
                                      }}
                                      className={cn(
                                        "w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                                        isTtActive
                                          ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                                          : "text-foreground hover:bg-muted"
                                      )}
                                    >
                                      <div className="flex items-center gap-3 truncate">
                                        <n.icon className={cn("w-4 h-4 shrink-0", isTtActive ? "" : "text-muted-foreground group-hover:text-primary")} />
                                        <span className="flex-1 text-left truncate">{n.label}</span>
                                      </div>
                                      <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground shrink-0", isExpanded && "rotate-90", isTtActive && "text-primary-foreground")} />
                                    </button>

                                    {isExpanded && (
                                      <ul className="pl-3.5 space-y-1 border-l-2 border-primary/25 ml-3 pt-1 pb-0.5">
                                        {TIMETABLE_OPTIONS.map((sub) => {
                                          const isSubActive = isTtActive && phdTimetableTab === sub.id;
                                          return (
                                            <li key={sub.id}>
                                              <button
                                                onClick={() => {
                                                  setActive("phd-timetables");
                                                  setPhdTimetableTab(sub.id);
                                                  setMobileNavOpen(false);
                                                  window.scrollTo({ top: 200, behavior: "smooth" });
                                                }}
                                                className={cn(
                                                  "w-full flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs font-medium transition-all text-left",
                                                  isSubActive
                                                    ? "bg-primary/10 text-primary font-semibold"
                                                    : "text-muted-foreground hover:text-foreground hover:bg-muted/60"
                                                )}
                                              >
                                                <span className={cn("w-1.5 h-1.5 rounded-full shrink-0", isSubActive ? "bg-primary" : "bg-muted-foreground/40")} />
                                                <span className="truncate">{sub.label}</span>
                                              </button>
                                            </li>
                                          );
                                        })}
                                      </ul>
                                    )}
                                  </li>
                                );
                              }

                              return (
                                <li key={n.id}>
                                  <button
                                    onClick={() => { setActive(n.id); setMobileNavOpen(false); window.scrollTo({ top: 200, behavior: "smooth" }); }}
                                    className={cn(
                                      "w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                                      active === n.id
                                        ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                                        : "text-foreground hover:bg-muted",
                                    )}
                                  >
                                    <n.icon className={cn("w-4 h-4 shrink-0", active === n.id ? "" : "text-muted-foreground group-hover:text-primary")} />
                                    <span className="flex-1 text-left truncate">{n.label}</span>
                                    {active === n.id && <ChevronRight className="w-4 h-4" />}
                                  </button>
                                </li>
                              );
                            })}
                          </ul>
                        </CollapsibleContent>
                      </Collapsible>
                    </li>
                    {resultsItems.map((n) => (
                      <li key={n.id}>
                        <button
                          onClick={() => { setActive(n.id); setMobileNavOpen(false); window.scrollTo({ top: 200, behavior: "smooth" }); }}
                          className={cn(
                            "w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                            active === n.id
                              ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                              : "text-foreground hover:bg-muted",
                          )}
                        >
                          <n.icon className={cn("w-4 h-4 shrink-0", active === n.id ? "" : "text-muted-foreground group-hover:text-primary")} />
                          <span className="flex-1 text-left truncate">{n.label}</span>
                          {active === n.id && <ChevronRight className="w-4 h-4" />}
                        </button>
                      </li>
                    ))}
                  </ul>
                </div>

                {contactItem && (
                  <div className="rounded-2xl border border-border bg-card shadow-sm overflow-hidden">
                    <button
                      onClick={() => { setActive(contactItem.id); setMobileNavOpen(false); window.scrollTo({ top: 200, behavior: "smooth" }); }}
                      className={cn(
                        "w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all group",
                        active === contactItem.id
                          ? "bg-gradient-to-r from-primary to-primary/80 text-primary-foreground shadow-md"
                          : "text-foreground hover:bg-muted",
                      )}
                    >
                      <contactItem.icon className={cn("w-4 h-4 shrink-0", active === contactItem.id ? "" : "text-muted-foreground group-hover:text-primary")} />
                      <span className="flex-1 text-left truncate">{contactItem.label}</span>
                      {active === contactItem.id && <ChevronRight className="w-4 h-4" />}
                    </button>
                  </div>
                )}
              </div>
            </aside>

            {/* CONTENT */}
            <section className="min-w-0">
              <AnimatePresence mode="wait">
                <motion.div
                  key={active}
                  initial={{ opacity: 0, y: 8 }}
                  animate={{ opacity: 1, y: 0 }}
                  exit={{ opacity: 0 }}
                  transition={{ duration: 0.25 }}
                >
                  {active === "overview" && <Overview />}
                  {active === "ug-notif" && (<>
                    <SectionHead icon={Megaphone} title="Notifications" subtitle="Official end-semester, regular, supplementary, re-evaluation and recounting notifications." />
                    <NotificationList items={ugNotifications} query={query} />
                  </>)}
                  {active === "ug-circulars" && (<>
                    <SectionHead icon={FileText} title="Circulars" subtitle="Latest circulars from the Controller of Examinations." />
                    <NotificationList items={ugCirculars} query={query} emptyMessage="No active circulars at this time. Please check back later or refer to the latest notifications." />
                  </>)}
                  {(active === "ug-timetables" || active === "ug-mid" || active === "ug-end") && (<>
                    <SectionHead
                      icon={Calendar}
                      title="Time Tables"
                      subtitle="UG Examination Time Tables for Mid Term Tests, Model Lab Tests, Practical\SEC End Semester, and Theory End Semester."
                    />

                    <div className="mb-6 p-4 rounded-xl border border-border bg-card shadow-sm space-y-3">
                      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <label htmlFor="ug-tt-select" className="text-sm font-semibold text-foreground flex items-center gap-2">
                          <Calendar className="w-4 h-4 text-primary" />
                          <span>Select Time Table Category:</span>
                        </label>
                        <div className="relative w-full sm:w-80">
                          <select
                            id="ug-tt-select"
                            value={ugTimetableTab}
                            onChange={(e) => setUgTimetableTab(e.target.value as TimetableCategory)}
                            aria-label="Select UG Time Table Category"
                            className="w-full bg-background border border-input rounded-lg px-3.5 py-2 text-sm font-medium text-foreground shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary appearance-none cursor-pointer pr-10"
                          >
                            {TIMETABLE_OPTIONS.map((opt) => (
                              <option key={opt.id} value={opt.id}>
                                {opt.label} ({ugItemCounts[opt.id]})
                              </option>
                            ))}
                          </select>
                          <div className="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-muted-foreground">
                            <ChevronRight className="w-4 h-4 rotate-90" />
                          </div>
                        </div>
                      </div>

                      <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        {TIMETABLE_OPTIONS.map((opt) => {
                          const isSelected = ugTimetableTab === opt.id;
                          const count = ugItemCounts[opt.id];
                          const Icon = opt.icon;
                          return (
                            <button
                              key={opt.id}
                              onClick={() => setUgTimetableTab(opt.id)}
                              className={cn(
                                "inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs md:text-sm font-medium transition-all",
                                isSelected
                                  ? "bg-primary text-primary-foreground shadow-sm"
                                  : "bg-muted/70 text-foreground hover:bg-muted hover:text-primary"
                              )}
                            >
                              <Icon className="w-3.5 h-3.5" />
                              <span>{opt.label}</span>
                              <span
                                className={cn(
                                  "px-1.5 py-0.5 rounded-full text-[11px] font-semibold leading-none",
                                  isSelected
                                    ? "bg-white/20 text-white"
                                    : "bg-background/80 text-muted-foreground border border-border/50"
                                )}
                              >
                                {count}
                              </span>
                            </button>
                          );
                        })}
                      </div>
                    </div>

                    <NotificationList
                      items={
                        ugTimetableTab === "mid-term"
                          ? ugMidTermTimetables
                          : ugTimetableTab === "model-lab"
                          ? ugModelLabTimetables
                          : ugTimetableTab === "practical-sec-end"
                          ? ugPracticalSecTimetables
                          : ugTheoryEndTimetables
                      }
                      query={query}
                      emptyMessage={`No active ${TIMETABLE_OPTIONS.find((o) => o.id === ugTimetableTab)?.label} time tables are available at this time.`}
                    />
                  </>)}
                  {active === "ug-fac" && (<>
                    <SectionHead icon={FileSpreadsheet} title="Formats — Faculty" subtitle="Forms and templates for invigilation, evaluation and lab awards." />
                    <NotificationList items={ugFacultyFormats} query={query} />
                  </>)}
                  {active === "ug-stu" && (<>
                    <SectionHead icon={FileSpreadsheet} title="Formats — Students" subtitle="Application forms for re-evaluation and recounting of answer scripts." />
                    <NotificationList items={ugStudentFormats} query={query} />
                  </>)}
                  {active === "ug-down" && (<>
                    <SectionHead icon={FolderDown} title="Downloads" subtitle="Question papers, regulations, syllabi and academic calendars." />
                    <NotificationList items={ugDownloads} query={query} />
                  </>)}
                  {active === "pg-notif" && (<>
                    <SectionHead icon={Megaphone} title="Notifications" subtitle="End-semester examination notifications for MBA, MCA and M.Tech." />
                    <NotificationList items={pgNotifications} query={query} />
                  </>)}
                  {active === "pg-circulars" && (<>
                    <SectionHead icon={FileText} title="Circulars" subtitle="Latest circulars and official examination updates." />
                    <NotificationList items={pgCirculars} query={query} emptyMessage="No active PG circulars are available right now." />
                  </>)}
                  {(active === "pg-timetables" || active === "pg-mid" || active === "pg-end") && (<>
                    <SectionHead
                      icon={Calendar}
                      title="Time Tables"
                      subtitle="PG Examination Time Tables for Mid Term Tests, Model Lab Tests, Practical\SEC End Semester, and Theory End Semester."
                    />

                    <div className="mb-6 p-4 rounded-xl border border-border bg-card shadow-sm space-y-3">
                      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <label htmlFor="pg-tt-select" className="text-sm font-semibold text-foreground flex items-center gap-2">
                          <Calendar className="w-4 h-4 text-primary" />
                          <span>Select Time Table Category:</span>
                        </label>
                        <div className="relative w-full sm:w-80">
                          <select
                            id="pg-tt-select"
                            value={pgTimetableTab}
                            onChange={(e) => setPgTimetableTab(e.target.value as TimetableCategory)}
                            aria-label="Select PG Time Table Category"
                            className="w-full bg-background border border-input rounded-lg px-3.5 py-2 text-sm font-medium text-foreground shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary appearance-none cursor-pointer pr-10"
                          >
                            {TIMETABLE_OPTIONS.map((opt) => (
                              <option key={opt.id} value={opt.id}>
                                {opt.label} ({pgItemCounts[opt.id]})
                              </option>
                            ))}
                          </select>
                          <div className="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-muted-foreground">
                            <ChevronRight className="w-4 h-4 rotate-90" />
                          </div>
                        </div>
                      </div>

                      <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        {TIMETABLE_OPTIONS.map((opt) => {
                          const isSelected = pgTimetableTab === opt.id;
                          const count = pgItemCounts[opt.id];
                          const Icon = opt.icon;
                          return (
                            <button
                              key={opt.id}
                              onClick={() => setPgTimetableTab(opt.id)}
                              className={cn(
                                "inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs md:text-sm font-medium transition-all",
                                isSelected
                                  ? "bg-primary text-primary-foreground shadow-sm"
                                  : "bg-muted/70 text-foreground hover:bg-muted hover:text-primary"
                              )}
                            >
                              <Icon className="w-3.5 h-3.5" />
                              <span>{opt.label}</span>
                              <span
                                className={cn(
                                  "px-1.5 py-0.5 rounded-full text-[11px] font-semibold leading-none",
                                  isSelected
                                    ? "bg-white/20 text-white"
                                    : "bg-background/80 text-muted-foreground border border-border/50"
                                )}
                              >
                                {count}
                              </span>
                            </button>
                          );
                        })}
                      </div>
                    </div>

                    <NotificationList
                      items={
                        pgTimetableTab === "mid-term"
                          ? pgMidTermTimetables
                          : pgTimetableTab === "model-lab"
                          ? pgModelLabTimetables
                          : pgTimetableTab === "practical-sec-end"
                          ? pgPracticalSecTimetables
                          : pgTheoryEndTimetables
                      }
                      query={query}
                      emptyMessage={`No active PG ${TIMETABLE_OPTIONS.find((o) => o.id === pgTimetableTab)?.label} time tables are available at this time.`}
                    />
                  </>)}
                  {active === "pg-fac" && (<>
                    <SectionHead icon={FileSpreadsheet} title="Formats — Faculty" subtitle="Official formats used by faculty for PG examinations." />
                    <NotificationList items={pgFacultyFormats} query={query} emptyMessage="No PG faculty formats are available right now." />
                  </>)}
                  {active === "pg-stu" && (<>
                    <SectionHead icon={FileSpreadsheet} title="Formats — Students" subtitle="Official forms and student request formats for PG examinations." />
                    <NotificationList items={pgStudentFormats} query={query} emptyMessage="No PG student formats are available right now." />
                  </>)}
                  {active === "pg-down" && (<>
                    <SectionHead icon={FolderDown} title="Downloads" subtitle="Question papers, archives and other downloadable resources for PG programmes." />
                    <div className="space-y-3">
                      <Collapsible open={pgDownloadsOpen.mba} onOpenChange={(open) => setPgDownloadsOpen((prev) => ({ ...prev, mba: open }))}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-lg border border-border bg-card text-sm md:text-base font-medium text-left hover:bg-muted transition-colors">
                          <span>MBA Question Papers</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", pgDownloadsOpen.mba && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-2">
                          <NotificationList items={pgDownloadsGroups.mba} query={query} emptyMessage="No MBA question papers are available right now." />
                        </CollapsibleContent>
                      </Collapsible>

                      <Collapsible open={pgDownloadsOpen.mca} onOpenChange={(open) => setPgDownloadsOpen((prev) => ({ ...prev, mca: open }))}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-lg border border-border bg-card text-sm md:text-base font-medium text-left hover:bg-muted transition-colors">
                          <span>MCA Question Papers</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", pgDownloadsOpen.mca && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-2">
                          <NotificationList items={pgDownloadsGroups.mca} query={query} emptyMessage="No MCA question papers are available right now." />
                        </CollapsibleContent>
                      </Collapsible>

                      <Collapsible open={pgDownloadsOpen.mtech} onOpenChange={(open) => setPgDownloadsOpen((prev) => ({ ...prev, mtech: open }))}>
                        <CollapsibleTrigger className="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-lg border border-border bg-card text-sm md:text-base font-medium text-left hover:bg-muted transition-colors">
                          <span>M.Tech Question Papers</span>
                          <ChevronRight className={cn("w-4 h-4 transition-transform text-muted-foreground", pgDownloadsOpen.mtech && "rotate-90")} />
                        </CollapsibleTrigger>
                        <CollapsibleContent className="pt-2">
                          <NotificationList items={pgDownloadsGroups.mtech} query={query} emptyMessage="No M.Tech question papers are available right now." />
                        </CollapsibleContent>
                      </Collapsible>
                    </div>
                  </>)}
                                    {active === "phd-notif" && (<>
                    <SectionHead icon={Megaphone} title="Notifications" subtitle="Official examination notices and updates for Ph.D. research scholars." />
                    <ComingSoonCard
                      title="Notifications — Coming Soon"
                      subtitle="Official Ph.D. examination notifications and announcements will be available here soon."
                    />
                  </>)}
                  {active === "phd-circulars" && (<>
                    <SectionHead icon={FileText} title="Circulars" subtitle="Latest examination circulars and notices for doctoral programs." />
                    <ComingSoonCard
                      title="Circulars — Coming Soon"
                      subtitle="Ph.D. examination circulars and guidelines are currently being prepared."
                    />
                  </>)}
                  {active === "phd-timetables" && (<>
                    <SectionHead
                      icon={Calendar}
                      title="Time Tables"
                      subtitle="Ph.D. examination time tables for Coursework, Comprehensive Viva, and Research evaluations."
                    />

                    <div className="mb-6 p-4 rounded-xl border border-border bg-card shadow-sm space-y-3">
                      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <label htmlFor="phd-tt-select" className="text-sm font-semibold text-foreground flex items-center gap-2">
                          <Calendar className="w-4 h-4 text-primary" />
                          <span>Select Time Table Category:</span>
                        </label>
                        <div className="relative w-full sm:w-80">
                          <select
                            id="phd-tt-select"
                            value={phdTimetableTab}
                            onChange={(e) => setPhdTimetableTab(e.target.value as TimetableCategory)}
                            aria-label="Select Ph.D. Time Table Category"
                            className="w-full bg-background border border-input rounded-lg px-3.5 py-2 text-sm font-medium text-foreground shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary appearance-none cursor-pointer pr-10"
                          >
                            {TIMETABLE_OPTIONS.map((opt) => (
                              <option key={opt.id} value={opt.id}>
                                {opt.label}
                              </option>
                            ))}
                          </select>
                          <div className="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-muted-foreground">
                            <ChevronRight className="w-4 h-4 rotate-90" />
                          </div>
                        </div>
                      </div>

                      <div className="flex flex-wrap items-center gap-2 pt-2 border-t border-border/60">
                        {TIMETABLE_OPTIONS.map((opt) => {
                          const isSelected = phdTimetableTab === opt.id;
                          const Icon = opt.icon;
                          return (
                            <button
                              key={opt.id}
                              onClick={() => setPhdTimetableTab(opt.id)}
                              className={cn(
                                "inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs md:text-sm font-medium transition-all",
                                isSelected
                                  ? "bg-primary text-primary-foreground shadow-sm"
                                  : "bg-muted/70 text-foreground hover:bg-muted hover:text-primary"
                              )}
                            >
                              <Icon className="w-3.5 h-3.5" />
                              <span>{opt.label}</span>
                            </button>
                          );
                        })}
                      </div>
                    </div>

                    <ComingSoonCard
                      title={`${TIMETABLE_OPTIONS.find((o) => o.id === phdTimetableTab)?.label} — Coming Soon`}
                      subtitle={`Schedules for Ph.D. ${TIMETABLE_OPTIONS.find((o) => o.id === phdTimetableTab)?.label} will be published here soon.`}
                    />
                  </>)}
                  {active === "phd-fac" && (<>
                    <SectionHead icon={FileSpreadsheet} title="Formats — Faculty" subtitle="Evaluation sheets, defense templates, and supervisor formats for doctoral research." />
                    <ComingSoonCard
                      title="Faculty Formats — Coming Soon"
                      subtitle="Official evaluation and defense formats for doctoral supervisors and faculty will be uploaded soon."
                    />
                  </>)}
                  {active === "phd-stu" && (<>
                    <SectionHead icon={FileSpreadsheet} title="Formats — Students" subtitle="Coursework registration and thesis submission formats for Ph.D. research scholars." />
                    <ComingSoonCard
                      title="Student Formats — Coming Soon"
                      subtitle="Doctoral student formats and submission templates will be available here soon."
                    />
                  </>)}
                  {active === "phd-down" && (<>
                    <SectionHead icon={FolderDown} title="Downloads" subtitle="Doctoral guidelines, academic regulations, syllabus copies, and resources." />
                    <ComingSoonCard
                      title="Downloads — Coming Soon"
                      subtitle="Ph.D. regulations, syllabus copies, and question papers will be downloadable here soon."
                    />
                  </>)}
                  {active === "results" && (<>
                    <SectionHead icon={GraduationCap} title="Results" subtitle="Official examination results and student portal for UG, PG, and Ph.D. programs." />
                    <NotificationList items={examResults} query={query} />
                  </>)}
                  {active === "apaar" && (<>
                    <SectionHead icon={IdCard} title="APAAR / ABC" subtitle="Automated Permanent Academic Account Registry and Academic Bank of Credits." />
                    <div className="rounded-xl border border-border bg-gradient-to-br from-primary/5 to-accent/5 p-6 mb-6">
                      <ShieldCheck className="w-8 h-8 text-primary mb-3" />
                      <p className="text-sm md:text-base text-foreground leading-relaxed">
                        APAAR ID (One Nation One Student ID) and the Academic Bank of Credits enable students to digitally store, transfer and accumulate academic credits across institutions under NEP 2020. All MITS students must generate their APAAR/ABC ID.
                      </p>
                    </div>
                    <NotificationList items={apaarAbc} query={query} />
                  </>)}

                  {active === "committee" && (<>
                    <SectionHead
                      icon={Users}
                      title="Examination Committee"
                      subtitle="Official orders, constitution, and governance of the University Examination Committee."
                    />

                    <div className="rounded-xl border border-border bg-gradient-to-br from-primary/5 to-accent/5 p-6 mb-6">
                      <div className="flex items-start gap-4">
                        <span className="shrink-0 w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                          <Users className="w-5 h-5" />
                        </span>
                        <div>
                          <h3 className="font-display font-semibold text-foreground text-base md:text-lg mb-1">
                            Constitution of Examination Committee
                          </h3>
                          <p className="text-sm text-muted-foreground leading-relaxed">
                            The Examination Committee oversees all academic evaluation policies, statutory compliance, examination conduct, and institutional integrity for undergraduate and postgraduate programs at MITS Deemed to be University.
                          </p>
                        </div>
                      </div>
                    </div>
                    <NotificationList items={examinationCommittee} query={query} />
                  </>)}
                  {active === "contact" && <Contact />}
                </motion.div>
              </AnimatePresence>
            </section>
          </div>
        </div>
      </main>
      <Footer />
    </div>
  );
};


const ComingSoonCard = ({ title, subtitle }: { title?: string; subtitle?: string }) => (
  <div className="rounded-2xl border border-dashed border-border bg-card/60 p-10 md:p-14 text-center shadow-sm">
    <div className="w-16 h-16 rounded-2xl bg-primary/10 text-primary mx-auto mb-4 flex items-center justify-center">
      <Clock className="w-8 h-8" />
    </div>
    <h3 className="font-display text-xl md:text-2xl font-bold text-foreground mb-2">
      {title || "Coming Soon"}
    </h3>
    <p className="text-sm md:text-base text-muted-foreground max-w-lg mx-auto leading-relaxed">
      {subtitle || "This section is currently being updated for Ph.D Programmes. Please check back soon or contact the Office of Controller of Examinations for immediate assistance."}
    </p>
  </div>
);

/* ---------------- Sub-views ---------------- */
const EmptyState = ({ message }: { message: string }) => (
  <div className="rounded-xl border border-dashed border-border bg-muted/30 p-10 text-center">
    <Clock className="w-10 h-10 text-muted-foreground mx-auto mb-3" />
    <p className="text-sm text-muted-foreground max-w-md mx-auto">{message}</p>
  </div>
);

const Overview = () => (
  <div>
    <SectionHead
      icon={Building2}
      title="Office of the Controller of Examinations"
      subtitle="Central authority for conduction, evaluation and certification of all university examinations."
    />
    <div className="rounded-2xl border border-border bg-card p-6 md:p-8 shadow-sm mb-10">
      <h3 className="font-display text-xl md:text-2xl font-semibold text-foreground mb-4">About</h3>
      <p className="text-sm md:text-base text-muted-foreground leading-relaxed max-w-4xl">
        The office of the Controller of Examinations is vital to the University. The O/o CoE is responsible for the entire examination system, including preparation, scheduling, and the conduct of Continuous Internal Assessments and End Semester Examinations. Key functions include ensuring the integrity and fairness of the evaluation process, processing and publishing results, managing examination records, handling student grievances, and ensuring compliance with academic regulations. The O/o CoE works closely with various academic departments to ensure the smooth functioning of the overall examination process.
      </p>
    </div>
    <h3 className="font-display text-xl md:text-2xl font-semibold text-foreground mb-4">Functions & Responsibilities</h3>
    <ul className="grid md:grid-cols-2 gap-3">
      {coeResponsibilities.map((r, i) => (
        <li key={i} className="flex gap-3 p-4 rounded-lg border border-border bg-card hover:border-primary/40 transition-colors">
          <span className="shrink-0 w-6 h-6 rounded-full bg-primary/10 text-primary text-sm font-bold flex items-center justify-center mt-0.5">{i + 1}</span>
          <p className="text-sm text-foreground leading-relaxed">{r}</p>
        </li>
      ))}
    </ul>
  </div>
);

const Contact = () => (
  <div>
    <SectionHead icon={Phone} title="Contact the Examination Office" subtitle="For grievances, certificates, verifications and general queries." />
    <div className="rounded-2xl overflow-hidden border border-border shadow-lg bg-gradient-to-br from-card to-card/60">
      <div className="bg-gradient-to-r from-[#0f2a44] via-[#163a5f] to-[#0f2a44] text-white p-6 border-b border-amber-400/20">
        <p className="text-xs uppercase tracking-widest text-[#ffd15c] font-bold">Controller of Examinations</p>
        <h3 className="font-display text-2xl md:text-3xl font-bold mt-1 text-[#ffd15c]">{coeOffice.name}</h3>
        <p className="text-white/90 text-sm">{coeOffice.designation}</p>
      </div>
      <div className="p-6 space-y-4">
        <div className="flex gap-3"><MapPin className="w-5 h-5 text-primary shrink-0 mt-0.5" /><p className="text-sm text-foreground">{coeOffice.address}</p></div>
        <div className="flex gap-3"><Phone  className="w-5 h-5 text-primary shrink-0 mt-0.5" /><a href={`tel:${coeOffice.phone}`} className="text-sm text-foreground hover:text-primary">{coeOffice.phone}</a></div>
        <div className="flex gap-3"><Mail   className="w-5 h-5 text-primary shrink-0 mt-0.5" /><a href={`mailto:${coeOffice.email}`} className="text-sm text-foreground hover:text-primary">{coeOffice.email}</a></div>
      </div>
    </div>
  </div>
);

export default Examinations;
