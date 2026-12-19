import { useState, useMemo, useEffect } from "react";
import Header from "@/components/Header";
import Footer from "@/components/Footer";
import SEO from "@/components/SEO";
import {
  Calendar, MapPin, Search, Filter, Sparkles, Building2,
  Tag, ExternalLink, ChevronRight, Loader2, PartyPopper, RefreshCw, Pin
} from "lucide-react";
import { Link, useSearchParams } from "react-router-dom";
import { getNewsEventImageSrc } from "@/data/newsEvents";
import { useLiveEvents, getCanonicalDept } from "@/hooks/useLiveEvents";
import { useAllCMSEvents, type CMSEvent } from "@/hooks/useDeptCMSData";
import EventDetailModal from "@/components/EventDetailModal";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";

const deptFilters = [
  { id: "all", label: "All Departments" },
  { id: "cse", label: "CSE" },
  { id: "ce", label: "Civil (CE)" },
  { id: "me", label: "Mechanical (ME)" },
  { id: "bsh", label: "BSH" },
  { id: "mca", label: "MCA" },
  { id: "mba", label: "MBA" },
  { id: "ece", label: "ECE" },
  { id: "eee", label: "EEE" },
  { id: "aiml", label: "AI & ML" },
  { id: "ai", label: "AI" },
  { id: "csecs", label: "Cyber Security" },
];

function matchesDeptFilter(e: CMSEvent, filterId: string): boolean {
  if (filterId === "all") return true;
  const canonical = getCanonicalDept(e.department);
  return canonical.key === filterId;
}

const NewsEventsCmsCard = ({
  item,
  onSelect,
}: {
  item: CMSEvent;
  onSelect: (id: number) => void;
}) => {
  const [imageFailed, setImageFailed] = useState(false);
  const dept = getCanonicalDept(item.department);
  const posterSrc = getNewsEventImageSrc(item.poster);
  const showImage = Boolean(posterSrc && !imageFailed);

  return (
    <div
      onClick={() => onSelect(item.id)}
      className="bg-card rounded-2xl overflow-hidden border border-border shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col cursor-pointer group"
    >
      <div className="relative aspect-[16/10] bg-slate-900 overflow-hidden">
        {showImage ? (
          <img
            src={posterSrc}
            alt={item.title}
            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            loading="lazy"
            onError={() => setImageFailed(true)}
          />
        ) : (
          <div className="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-300">
            <Calendar className="w-10 h-10 mb-2 text-secondary opacity-80" />
            <span className="text-xs uppercase tracking-wider font-semibold text-slate-400">Department of</span>
            <span className="font-bold text-sm text-white mt-0.5">{dept.name}</span>
          </div>
        )}
        <span className="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide bg-secondary/90 text-white backdrop-blur-sm shadow-sm">
          {dept.badge}
        </span>
        {item.type && (
          <span className="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 text-primary backdrop-blur-sm shadow-sm">
            {item.type}
          </span>
        )}
      </div>

      <div className="p-5 flex-1 flex flex-col justify-between">
        <div>
          <h2 className="font-display text-base font-bold text-card-foreground group-hover:text-primary transition-colors line-clamp-2 leading-snug mb-2">
            {item.title}
          </h2>
          {item.description ? (
            <p className="text-sm text-muted-foreground line-clamp-2 mb-4 leading-relaxed">
              {item.description.replace(/<[^>]+>/g, "")}
            </p>
          ) : (
            <p className="text-sm text-muted-foreground/70 italic line-clamp-2 mb-4">
              Click to view complete event schedule, resource persons, and coordinators.
            </p>
          )}
        </div>

        <div className="pt-3 border-t border-border/60 flex items-center justify-between text-xs text-muted-foreground">
          <div className="flex items-center gap-1.5 font-medium">
            <Calendar className="w-3.5 h-3.5 text-primary" />
            <span>{item.date || item.from_date || "Date TBA"}</span>
          </div>
          {item.venue && (
            <div className="flex items-center gap-1 line-clamp-1 max-w-[140px]">
              <MapPin className="w-3.5 h-3.5 text-secondary flex-shrink-0" />
              <span className="truncate">{item.venue}</span>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

const NewsEventsHighlightCard = ({ item }: { item: any }) => {
  const [imageFailed, setImageFailed] = useState(false);
  const imageSrc = getNewsEventImageSrc(item.image);
  const showImage = Boolean(imageSrc && !imageFailed);

  return (
    <Link
      to={`/news-events/${item.slug}`}
      className="bg-card rounded-xl overflow-hidden shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-border group relative flex flex-col justify-between"
    >
      <div>
        <div className="aspect-[16/10] overflow-hidden relative bg-slate-900">
          {item.pinned && (
            <div className="absolute top-3 left-3 z-10 inline-flex items-center gap-1 rounded-full bg-[#b30000] px-2.5 py-1 text-[11px] font-bold text-white shadow-md backdrop-blur">
              <Pin className="w-3 h-3 fill-white" /> Pinned
            </div>
          )}
          {showImage ? (
            <img
              src={imageSrc}
              alt={item.title}
              className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
              loading="lazy"
              onError={() => setImageFailed(true)}
            />
          ) : (
            <div className="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-300">
              <Calendar className="w-10 h-10 mb-2 text-secondary opacity-80" />
              <span className="text-xs uppercase tracking-wider font-semibold text-slate-400">Campus Event</span>
              <span className="font-bold text-sm text-white mt-0.5">{item.category || "MITS"}</span>
            </div>
          )}
        </div>
        <div className="p-5">
          <span className="text-sm font-semibold text-secondary uppercase tracking-wider">{item.category}</span>
          <h2 className="font-display text-lg font-semibold text-card-foreground mt-2 mb-2 group-hover:text-primary transition-colors line-clamp-2">
            {item.title}
          </h2>
          <p className="text-sm text-muted-foreground line-clamp-2 mb-4">{item.excerpt}</p>
        </div>
      </div>

      <div className="p-5 pt-0 space-y-2 text-sm text-muted-foreground border-t border-border/40 mt-2">
        <div className="flex items-center gap-2 pt-3">
          <Calendar className="w-4 h-4 text-primary" />
          <span>{item.date}</span>
        </div>
        {item.location && (
          <div className="flex items-center gap-2">
            <MapPin className="w-4 h-4 text-secondary" />
            <span className="line-clamp-1">{item.location}</span>
          </div>
        )}
      </div>
    </Link>
  );
};

const NewsEvents = () => {
  const { events: liveEvents } = useLiveEvents();
  const { events: cmsEvents, loading: cmsLoading, refresh } = useAllCMSEvents();
  const [selectedDept, setSelectedDept] = useState("all");
  const [searchQuery, setSearchQuery] = useState("");
  const [selectedEventId, setSelectedEventId] = useState<number | null>(null);

  const [searchParams, setSearchParams] = useSearchParams();
  const urlTab = searchParams.get("tab");
  const [activeTab, setActiveTab] = useState<"highlights" | "cms">(
    urlTab === "highlights" ? "highlights" : "cms"
  );

  useEffect(() => {
    if (urlTab === "highlights" || urlTab === "cms") {
      setActiveTab(urlTab);
    }
  }, [urlTab]);

  const handleTabChange = (tab: "highlights" | "cms") => {
    setActiveTab(tab);
    setSearchParams({ tab });
  };

  const filteredCmsEvents = useMemo(() => {
    return cmsEvents.filter((e) => {
      const matchesDept = matchesDeptFilter(e, selectedDept);
      const q = searchQuery.toLowerCase().trim();
      const matchesSearch =
        !q ||
        e.title?.toLowerCase().includes(q) ||
        e.department?.toLowerCase().includes(q) ||
        e.venue?.toLowerCase().includes(q) ||
        e.type?.toLowerCase().includes(q) ||
        e.description?.toLowerCase().includes(q);
      return matchesDept && matchesSearch;
    });
  }, [cmsEvents, selectedDept, searchQuery]);

  return (
    <div className="min-h-screen bg-background">
      <Header />
      <SEO
        title="News, Events & Campus Updates | MITS Madanapalle"
        description="Browse latest campus events, technical workshops, seminars and institutional updates across all engineering and management departments at MITS."
        canonical="/news-events"
      />
      <main className="pt-24 pb-20">
        <section className="py-12 bg-muted/30 border-b border-border">
          <div className="container mx-auto px-4">
            <div className="text-center max-w-3xl mx-auto mb-8">
              <nav aria-label="Breadcrumb" className="flex justify-center mb-3">
                <ol className="flex items-center gap-1.5 text-sm">
                  <li><Link to="/" className="text-muted-foreground hover:text-foreground transition-colors">Home</Link></li>
                  <li className="text-muted-foreground">/</li>
                  <li className="text-foreground font-semibold">News &amp; Events</li>
                </ol>
              </nav>
              <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold tracking-widest uppercase mb-3">
                <Sparkles className="w-3.5 h-3.5" />
                Live Campus Portal
              </div>
              <h1 className="font-display text-4xl md:text-5xl font-bold text-foreground mb-4">
                Campus Events &amp; News
              </h1>
              <p className="text-muted-foreground text-lg">
                Explore seminars, guest lectures, industrial visits, workshops, and institutional achievements happening across all departments at MITS.
              </p>
            </div>

            {/* View Switcher Tabs */}
            <div className="flex flex-wrap items-center justify-center gap-3 mb-8">
              <button
                onClick={() => handleTabChange("cms")}
                className={`px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200 flex items-center gap-2 ${
                  activeTab === "cms"
                    ? "bg-primary text-white shadow-md shadow-primary/20"
                    : "bg-card text-muted-foreground hover:text-foreground border border-border"
                }`}
              >
                <PartyPopper className="w-4 h-4" />
                Departmental Events
                <span className={`px-2 py-0.5 rounded-full text-xs font-bold ${
                  activeTab === "cms" ? "bg-white/20 text-white" : "bg-muted text-foreground"
                }`}>
                  {cmsEvents.length}
                </span>
              </button>
              <button
                onClick={() => handleTabChange("highlights")}
                className={`px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200 flex items-center gap-2 ${
                  activeTab === "highlights"
                    ? "bg-primary text-white shadow-md shadow-primary/20"
                    : "bg-card text-muted-foreground hover:text-foreground border border-border"
                }`}
              >
                <Building2 className="w-4 h-4" />
                Institutional Highlights
                <span className={`px-2 py-0.5 rounded-full text-xs font-bold ${
                  activeTab === "highlights" ? "bg-white/20 text-white" : "bg-muted text-foreground"
                }`}>
                  {liveEvents.length}
                </span>
              </button>
            </div>

            {activeTab === "cms" && (
              <div className="bg-card border border-border rounded-2xl p-5 shadow-sm max-w-5xl mx-auto mb-10">
                {/* Search Bar */}
                <div className="flex flex-col md:flex-row gap-3 mb-4">
                  <div className="relative flex-1">
                    <Search className="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-muted-foreground" />
                    <input
                      type="text"
                      placeholder="Search events by title, department, venue, or keyword…"
                      value={searchQuery}
                      onChange={(e) => setSearchQuery(e.target.value)}
                      className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-input bg-background text-foreground text-sm focus:outline-none focus:ring-2 focus:ring-primary/20"
                    />
                  </div>
                  <Button
                    variant="outline"
                    onClick={() => refresh()}
                    disabled={cmsLoading}
                    className="flex items-center gap-2 text-sm"
                  >
                    <RefreshCw className={`w-3.5 h-3.5 ${cmsLoading ? "animate-spin" : ""}`} />
                    Refresh
                  </Button>
                </div>

                {/* Department Filter Chips */}
                <div className="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                  <Filter className="w-3.5 h-3.5 text-muted-foreground flex-shrink-0" />
                  <span className="text-xs font-semibold text-muted-foreground uppercase flex-shrink-0">Filter:</span>
                  {deptFilters.map((df) => (
                    <button
                      key={df.id}
                      onClick={() => setSelectedDept(df.id)}
                      className={`px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap transition-colors flex-shrink-0 ${
                        selectedDept === df.id
                          ? "bg-secondary text-white font-semibold shadow-sm"
                          : "bg-muted/60 text-muted-foreground hover:bg-muted hover:text-foreground"
                      }`}
                    >
                      {df.label}
                    </button>
                  ))}
                </div>
              </div>
            )}
          </div>
        </section>

        <section className="py-12">
          <div className="container mx-auto px-4">
            {activeTab === "cms" ? (
              <>
                {cmsLoading && cmsEvents.length === 0 ? (
                  <div className="flex flex-col items-center justify-center py-20 gap-3">
                    <Loader2 className="w-8 h-8 animate-spin text-primary" />
                    <p className="text-muted-foreground font-medium">Loading live campus events from database…</p>
                  </div>
                ) : filteredCmsEvents.length === 0 ? (
                  <div className="text-center py-20 bg-card rounded-2xl border border-border max-w-xl mx-auto p-8">
                    <PartyPopper className="w-12 h-12 text-muted-foreground mx-auto mb-3 opacity-40" />
                    <h3 className="text-lg font-bold text-foreground mb-1">No Events Found</h3>
                    <p className="text-muted-foreground text-sm mb-4">
                      No events match your current filter criteria. Try clearing your search or selecting &ldquo;All Departments&rdquo;.
                    </p>
                    <Button variant="outline" onClick={() => { setSelectedDept("all"); setSearchQuery(""); }}>
                      Reset Filters
                    </Button>
                  </div>
                ) : (
                  <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {filteredCmsEvents.map((item) => (
                      <NewsEventsCmsCard
                        key={item.id}
                        item={item}
                        onSelect={setSelectedEventId}
                      />
                    ))}
                  </div>
                )}
              </>
            ) : (
              /* Campus Events & Highlights (Google Sheet + Baseline Events) */
              <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-7">
                {liveEvents.map((item) => (
                  <NewsEventsHighlightCard key={item.slug} item={item} />
                ))}
              </div>
            )}
          </div>
        </section>

        <section className="py-12 bg-muted/20 border-t border-border">
          <div className="container mx-auto px-4 max-w-5xl">
            <h2 className="font-display text-xl md:text-2xl font-bold text-foreground mb-3">
              Academic Seminars, Workshops &amp; Institutional Highlights at MITS Madanapalle
            </h2>
            <p className="text-sm text-muted-foreground leading-relaxed mb-5">
              Stay updated with technical symposiums, IEEE and CSI chapter workshops, faculty development programmes, alumni interactions, and national-level hackathons hosted by Madanapalle Institute of Technology &amp; Science across its four schools and ten engineering and management departments.
            </p>
            <div className="flex flex-wrap gap-2.5">
              {[
                { label: "Campus Gallery", to: "/gallery" },
                { label: "Campus Newsletters", to: "/newsletter" },
                { label: "Academic Calendar", to: "/academic-calendar" },
                { label: "Departments", to: "/departments" },
                { label: "Placements", to: "/placements" },
                { label: "Admissions", to: "/admissions" },
              ].map((item) => (
                <Link
                  key={item.to}
                  to={item.to}
                  className="px-4 py-2 rounded-full bg-card border border-border text-xs sm:text-sm font-semibold text-foreground hover:border-primary hover:text-primary transition-colors"
                >
                  {item.label}
                </Link>
              ))}
            </div>
          </div>
        </section>
      </main>

      {selectedEventId && (
        <EventDetailModal
          eventId={selectedEventId}
          onClose={() => setSelectedEventId(null)}
        />
      )}

      <Footer />
    </div>
  );
};

export default NewsEvents;
