import { SITE_URL, buildCanonicalUrl } from "@/components/SEO";

export interface PageSeoMeta {
  title: string;
  description: string;
  keywords: string;
  h1?: string;
  subtitle?: string;
}

/**
 * Centralized keyword-mapped SEO metadata aligned with the MITS Keyword Research
 * workbook (MITS & Arfat sheets) and SEO Audit & Migration Plan (A11 / A12).
 * Titles are kept <= 60 characters and descriptions <= 155 characters.
 */
export const CORE_SEO_META: Record<string, PageSeoMeta> = {
  homepage: {
    title: "MITS Madanapalle – Deemed University in Andhra Pradesh",
    description:
      "Madanapalle Institute of Technology & Science (MITS), NAAC A+ Deemed University in Andhra Pradesh. B.Tech, M.Tech, MBA, MCA with 94% placement.",
    keywords:
      "madanapalle institute of technology and science, mits madanapalle, deemed university in andhra pradesh, deemed university in ap, universities in andhra pradesh, best university in andhra pradesh, deemed university in madanapalle",
    h1: "MITS Madanapalle – NAAC A+ Deemed University in Andhra Pradesh",
  },
  departments: {
    title: "B.Tech Branches & Engineering Departments | MITS Madanapalle",
    description:
      "Explore B.Tech branches & departments at MITS Madanapalle: CSE, AI & ML, Data Science, Cyber Security, ECE, EEE, Mechanical, Civil, MBA & MCA.",
    keywords:
      "b tech branches, engineering branches list, b tech branches list, b tech top branches, best branch of b tech, b tech courses in andhra pradesh, mits madanapalle courses",
  },
  admissions: {
    title: "MITS Admissions 2027 – Admission for B.Tech, MBA & MCA",
    description:
      "Apply for MITS Admissions 2027 for B.Tech, M.Tech, MBA & MCA in Andhra Pradesh. Lateral entry, EAPCET counselling, direct admission & fee structure.",
    keywords:
      "mits admission, admission for btech, btech admission in andhra pradesh, best colleges for btech cse direct admission, madanapalle institute of technology and science admissions, mits madanapalle fee structure, b tech lateral entry admission in andhra pradesh",
  },
  placements: {
    title: "MITS Placements – Best Placement Engineering College in AP",
    description:
      "Explore MITS Madanapalle placements: 94% placement rate, ₹21 LPA highest & ₹6.8 LPA average package, 5,676+ offers and 200+ top recruiters across AP.",
    keywords:
      "best placement engineering colleges in ap, mits placements, mits madanapalle placements, best placement colleges in andhra pradesh, top placement engineering colleges in ap",
  },
  schoolOfEngineering: {
    title: "School of Engineering – Top Engineering College in AP | MITS",
    description:
      "MITS School of Engineering in Madanapalle, AP offers NBA-accredited B.Tech programmes in CSE, AI & ML, Data Science, ECE, EEE, Mechanical & Civil.",
    keywords:
      "top engineering colleges in ap, best engineering colleges in ap, top engineering universities in andhra pradesh, engineering colleges in madanapalle, top btech colleges in ap, engineering colleges in annamayya district",
  },
};

export const DEPARTMENT_SEO_META: Record<string, PageSeoMeta> = {
  cse: {
    title: "B.Tech Computer Science & Engineering (CSE) | MITS",
    description:
      "Study B.Tech Computer Science & Engineering at MITS Madanapalle, among top CSE colleges in AP. NBA-accredited curriculum, AI/Cloud labs & 94% placements.",
    keywords:
      "b tech computer science and engineering, b tech cse, b tech cse course, btech in computer science and engineering, best cse colleges in ap, top engineering colleges in ap for cse, mits madanapalle cse",
  },
  aiml: {
    title: "B.Tech CSE (AI & ML) in Andhra Pradesh | MITS Madanapalle",
    description:
      "Pursue B.Tech in Artificial Intelligence & Machine Learning (CSE AI & ML) at MITS Madanapalle, AP. GPU labs, deep learning projects & top placements.",
    keywords:
      "b tech ai and ml, b tech in artificial intelligence and machine learning, cse ai ml, b tech cse ai and ml, best colleges for ai and ml in andhra pradesh, b tech ai and ml in madanapalle",
  },
  ai: {
    title: "B.Tech CSE Artificial Intelligence Course | MITS Madanapalle",
    description:
      "Enroll in B.Tech CSE (Artificial Intelligence) at MITS Madanapalle, AP. Industry-aligned AI & Data Science labs, research mentorship & placements.",
    keywords:
      "b tech cse artificial intelligence, b tech computer science artificial intelligence, artificial intelligence course in btech, b tech artificial intelligence in andhra pradesh, best artificial intelligence colleges in andhra pradesh",
  },
  cseds: {
    title: "B.Tech in Data Science (CSE-DS) | MITS Madanapalle",
    description:
      "Join B.Tech CSE (Data Science) at MITS Madanapalle, Andhra Pradesh. Master big data, analytics, machine learning and secure top IT placements.",
    keywords:
      "b tech in data science, cse data science, b tech cse data science, data science colleges in andhra pradesh, ai and data science colleges in andhra pradesh, best data science colleges in andhra pradesh",
  },
  csecs: {
    title: "B.Tech Cyber Security (CSE-CS) | MITS Madanapalle",
    description:
      "Study B.Tech in Cyber Security at MITS Madanapalle, Andhra Pradesh. Ethical hacking, network defense labs & strong industry placements in AP.",
    keywords:
      "b tech cyber security, btech in cyber security, cse cyber security, b tech cse cyber security, b tech in cyber security colleges, cse cyber security colleges in ap",
  },
  ece: {
    title: "B.Tech ECE – Electronics & Communication | MITS Madanapalle",
    description:
      "Explore B.Tech Electronics & Communication Engineering (ECE) at MITS Madanapalle, AP. VLSI, embedded systems, IoT labs & top ECE placements.",
    keywords:
      "b tech ece, b tech in electronics and communication engineering, b tech electronics and communication engineering, best ece colleges in andhra pradesh, top ece colleges in andhra pradesh, b tech ece in madanapalle",
  },
  eee: {
    title: "B.Tech EEE – Electrical & Electronics | MITS Madanapalle",
    description:
      "Study B.Tech Electrical & Electronics Engineering (EEE) at MITS Madanapalle, AP. Smart grids, power electronics, EV labs & core sector placements.",
    keywords:
      "b tech eee, electrical and electronics engineering, b tech electrical and electronics engineering, b tech eee course, best eee colleges in ap, eee colleges in andhra pradesh",
  },
  me: {
    title: "B.Tech Mechanical Engineering in AP | MITS Madanapalle",
    description:
      "Discover B.Tech Mechanical Engineering at MITS Madanapalle, AP. Advanced CAD/CAM, robotics, thermal labs & top core engineering placements.",
    keywords:
      "b tech mechanical engineering, b tech mechanical engineering courses, b tech mechanical engineering course details, best mechanical engineering colleges in ap, top mechanical engineering colleges in ap",
  },
  ce: {
    title: "B.Tech Civil Engineering College in AP | MITS Madanapalle",
    description:
      "Study B.Tech Civil Engineering at MITS Madanapalle, Andhra Pradesh. Structural, geotechnical & BIM labs with top infrastructure placements.",
    keywords:
      "b tech civil engineering, b tech civil engineering college, b tech civil engineering course, best civil engineering colleges in ap, best civil engineering colleges in andhra pradesh",
  },
  cst: {
    title: "Computer Science & Technology (CST) | MITS Madanapalle",
    description:
      "Explore B.Tech Computer Science & Technology (CST) at MITS Madanapalle. Modern software engineering labs, industry projects & strong placements.",
    keywords:
      "computer science and technology, b tech cst mits, b tech cst andhra pradesh, mits madanapalle cst",
  },
  mba: {
    title: "MBA Programme – School of Management | MITS Madanapalle",
    description:
      "Pursue NBA-accredited MBA at MITS Madanapalle, AP. Finance, Marketing, HR & Business Analytics specializations with strong corporate placements.",
    keywords:
      "mits mba, mba in madanapalle, mba colleges in andhra pradesh, mits school of management",
  },
  mca: {
    title: "MCA Programme – Master of Computer Applications | MITS",
    description:
      "Join NBA-accredited MCA at MITS Madanapalle, Andhra Pradesh. Full-stack software development, cloud computing, AI labs & IT placements.",
    keywords:
      "mits mca, master of computer applications andhra pradesh, mca colleges in madanapalle",
  },
  bsh: {
    title: "Basic Sciences & Humanities | MITS Madanapalle",
    description:
      "Department of Basic Sciences & Humanities at MITS Madanapalle supporting Physics, Chemistry, Mathematics & English communication for B.Tech students.",
    keywords:
      "basic sciences and humanities mits, mits madanapalle humanities, first year btech mits",
  },
  bba: {
    title: "BBA Programme – Management Studies | MITS Madanapalle",
    description:
      "Undergraduate BBA programme at MITS Madanapalle building business foundations, analytics & leadership skills for corporate careers and MBA.",
    keywords:
      "bba mits madanapalle, bba in andhra pradesh, undergraduate management mits",
  },
  bca: {
    title: "BCA Programme – Computer Applications | MITS Madanapalle",
    description:
      "Undergraduate BCA programme at MITS Madanapalle focused on programming, web development, databases & industry-ready computing skills.",
    keywords:
      "bca mits madanapalle, bca in andhra pradesh, computer applications mits",
  },
};

export function buildCourseSchema(deptKey: string, name: string, description: string) {
  const canonicalUrl = buildCanonicalUrl(`/department/${deptKey}`);
  return {
    "@context": "https://schema.org",
    "@type": "Course",
    "name": name,
    "description": description,
    "url": canonicalUrl,
    "provider": {
      "@type": "CollegeOrUniversity",
      "name": "Madanapalle Institute of Technology & Science",
      "sameAs": `${SITE_URL}/`,
    },
  };
}
