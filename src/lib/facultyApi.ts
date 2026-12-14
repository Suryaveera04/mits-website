/**
 * MITS Faculty API Service and Data Mapper
 * Fetches and transforms faculty data from the live database API.
 */

import fallbackData from "@/data/facultyApiFallback.json";
import officialFacultyList from "@/data/officialFacultyList.json";
import { slugifyFaculty, cleanFacultyName, hasPhdDegree } from "./facultySlug";
import type { FacultyMember } from "@/data/departmentData";
import type { FacultyProfile, FacultySection } from "@/data/facultyProfiles";

export interface APIRole {
  _id?: string;
  roleTitle?: string;
  level?: string;
  startDate?: string;
  endDate?: string | null;
  isCurrentlyHolding?: boolean;
  description?: string;
}

export interface APIPhd {
  topic?: string;
  university?: string;
  yearOfAward?: number | string;
  status?: string;
}

export interface APIEducationDegree {
  degree?: string;
  university?: string;
  school?: string;
  board?: string;
  percentage?: number | string;
  yearOfPassing?: number | string;
}

export interface APIPublication {
  _id?: string;
  faculty?: string;
  title?: string;
  type?: string;
  authors?: string[];
  journalOrConferenceName?: string;
  publicationDate?: string;
  issnIsbn?: string;
  doiUrl?: string;
  status?: string;
  abstract?: string;
  keywords?: string[];
  volume?: string;
  issue?: string;
  pages?: string;
  citationCount?: number;
  publisher?: string;
  createdAt?: string;
  updatedAt?: string;
}

export interface APICertification {
  _id?: string;
  name?: string;
  title?: string;
  issuingAuthority?: string;
  issuingOrganization?: string;
  year?: number | string;
  issueDate?: string;
  credentialId?: string;
  credentialUrl?: string;
}

export interface APIPreviousEmployment {
  _id?: string;
  organization?: string;
  designation?: string;
  employmentType?: string;
  startDate?: string;
  endDate?: string | null;
  isCurrent?: boolean;
  responsibilities?: string;
}

export interface APISubjectTaught {
  _id?: string;
  name?: string;
  programLevel?: string;
  semester?: string;
  year?: string | number;
}

export interface APICourseDeveloped {
  _id?: string;
  name?: string;
  programLevel?: string;
}

export interface APILaboratoryHandled {
  _id?: string;
  name?: string;
  programLevel?: string;
  semester?: string;
  year?: string | number;
  toolsUsed?: string;
  manualUrl?: string;
}

export interface APIFacultyDepartment {
  _id?: string;
  name?: string;
  code?: string;
}

export interface APIFacultyMember {
  _id: string;
  fullName: string;
  email: string;
  department: APIFacultyDepartment;
  designation: string;
  profilePhoto?: string;
  experience?: number;
  specialization?: string[];
  phd?: APIPhd;
  pg?: APIEducationDegree;
  ug?: APIEducationDegree;
  tenth?: APIEducationDegree;
  twelfth?: APIEducationDegree;
  academicAdministrationRoles?: APIRole[];
  publications?: APIPublication[];
  certifications?: APICertification[];
  previousEmployment?: APIPreviousEmployment[];
  subjectsTaught?: APISubjectTaught[];
  coursesDeveloped?: APICourseDeveloped[];
  laboratoriesHandled?: APILaboratoryHandled[];
  teamDisplayOrder?: number;
  institutionCadre?: "University" | "Autonomous" | "Both" | string;
}

export interface APIFacultyResponse {
  success: boolean;
  count: number;
  data: APIFacultyMember[];
}

// Production requests route through the server-side proxy (Cloudflare Worker)
// which injects the API key via server secrets so no API key is ever exposed in browser JS or headers.
export const FACULTY_API_URL = "https://mits-cms-proxy.23691a4054.workers.dev/faculty/public-profiles";
export const PHOTO_BASE_URL = "https://engageai.mits.ac.in/mitsfaculty/api/v1";

/**
 * Maps department code or name from the API to website department keys
 */
export function mapApiDeptToDeptKey(code?: string, name?: string): string {
  const rawC = (code || "").toUpperCase().trim();
  const c = rawC.replace(/\s*-\s*/g, "-");
  const n = (name || "").toUpperCase().trim();

  // 1. Exact Department Code Checks
  if (c === "CSE-AIML" || c === "AIML" || c === "AI&ML" || c === "AI-ML" || c.includes("AIML") || c.includes("AI AND ML")) return "aiml";
  if (c === "CSE-AIDS" || c === "CSE-DS" || c === "AIDS" || c === "DS") return "cseds";
  if (c === "CSE-AI" || c === "AI") return "ai";
  if (c === "CSE") return "cse";
  if (c === "CST") return "cst";
  if (c === "CSE-CS" || c === "CS") return "csecs";
  if (c === "ECE") return "ece";
  if (c === "EEE") return "eee";
  if (c === "CE" || c === "CIVIL") return "ce";
  if (c === "ME" || c === "MECH") return "me";
  if (c === "MCA") return "mca";
  if (c === "MBA") return "mba";
  if (
    c === "CHY" ||
    c === "PHY" ||
    c === "EFL" ||
    c === "MATH" ||
    c === "HUM" ||
    c === "BSH" ||
    c === "M" ||
    c === "HU" ||
    c.includes("ENGLISH") ||
    c.includes("MATH") ||
    c.includes("PHYSIC") ||
    c.includes("CHEMIS")
  ) {
    return "bsh";
  }
  if (c === "BIO" || c === "BIOINFO") return "bioinfo";
  if (c === "CTO" || c === "ADMIN") return "admin";

  // 2. Exact / Partial Department Name Checks
  if (n.includes("MACHINE LEARNING") || n.includes("AIML") || n.includes("AI & ML") || n.includes("AI AND ML")) return "aiml";
  if (n.includes("DATA SCIENCE") || n.includes("AIDS")) return "cseds";
  if (n.includes("ARTIFICIAL INTELLIGENCE")) return "ai";
  if (n.includes("ELECTRICAL AND ELECTRONICS") || n.includes("ELECTRICAL & ELECTRONICS")) return "eee";
  if (n.includes("ELECTRONICS & COMMUNICATION") || n.includes("ELECTRONICS AND COMMUNICATION")) return "ece";
  if (n.includes("CYBER SECURITY")) return "csecs";
  if (n.includes("COMPUTER SCIENCE AND TECHNOLOGY") || n.includes("COMPUTER SCIENCE & TECHNOLOGY")) return "cst";
  if (n.includes("COMPUTER SCIENCE")) return "cse";
  if (n.includes("CIVIL")) return "ce";
  if (n.includes("MECHANICAL")) return "me";
  if (n.includes("COMPUTER APPLICATIONS") || n.includes("MCA")) return "mca";
  if (n.includes("MANAGEMENT") || n.includes("BUSINESS") || n.includes("MBA")) return "mba";
  if (
    n.includes("CHEMISTRY") ||
    n.includes("PHYSICS") ||
    n.includes("ENGLISH") ||
    n.includes("MATHEMATICS") ||
    n.includes("HUMANITIES") ||
    n.includes("BASIC SCIENCES")
  ) {
    return "bsh";
  }
  if (n.includes("BIOINFORMATICS") || n.includes("BIOTECHNOLOGY")) return "bioinfo";
  if (n.includes("CTO") || n.includes("ADMINISTRATION")) return "admin";

  return "cse"; // default fallback
}

/**
 * Returns the specific sub-department title for BSH members
 */
export function getBshSubDepartment(code?: string, name?: string): string {
  const c = (code || "").toUpperCase().trim();
  const n = (name || "").toUpperCase().trim();

  if (c === "CHY" || n.includes("CHEMIS")) return "Department of Chemistry";
  if (c === "PHY" || n.includes("PHYSIC")) return "Department of Physics";
  if (c === "EFL" || n.includes("ENGLISH")) return "Department of English & Foreign Languages";
  if (c === "MATH" || c === "M" || n.includes("MATH")) return "Department of Mathematics";
  if (c === "HUM" || c === "HU" || n.includes("HUMANIT")) return "Department of Humanities";
  return "Department of Basic Sciences";
}

/**
 * Builds the full URL for a faculty photo with fallback handling
 */
export function getFacultyPhotoUrl(photoPath?: string): string | undefined {
  if (!photoPath) return undefined;
  
  let clean = photoPath.trim();
  // Strip any local dev host/port regardless of scheme or format
  clean = clean.replace(/^(?:https?:)?\/\/(?:127\.0\.0\.1|localhost):5005/i, "");
  clean = clean.replace(/^(?:127\.0\.0\.1|localhost):5005/i, "");
  clean = clean.replace(/(?:127\.0\.0\.1|localhost):5005/gi, "");

  if (!clean || clean === "/") return undefined;

  if (clean.startsWith("http://") || clean.startsWith("https://")) {
    return clean;
  }
  const cleanPath = clean.startsWith("/") ? clean : `/${clean}`;
  const isLocal = typeof window !== "undefined" && (window.location.hostname === "localhost" || window.location.hostname === "127.0.0.1");
  const base = isLocal ? "/faculty-api/v1" : PHOTO_BASE_URL;
  return `${base}${cleanPath}`;
}

/**
 * Cleans institution / university strings from database artifacts (tabs, trailing punctuation, placeholders)
 */
export function cleanInstitutionName(raw?: string | null): string {
  if (!raw) return "";
  let clean = raw
    .replace(/&amp;/g, "&")
    .replace(/[\t\r\n]+/g, " ")
    .replace(/\s+/g, " ")
    .trim();
  clean = clean.replace(/^[-,.\s]+|[-,.\s]+$/g, "");
  const lower = clean.toLowerCase();
  if (
    !clean ||
    lower === "-" ||
    lower === "na" ||
    lower === "n/a" ||
    lower === "none" ||
    lower === "nil" ||
    lower === "not applicable" ||
    lower === "."
  ) {
    return "";
  }
  return clean;
}

/**
 * Cleans degree titles removing leading bullets, HTML entities, and formatting artifacts
 */
export function cleanDegreeName(raw?: string | null): string {
  if (!raw) return "";
  let clean = raw
    .replace(/&amp;/g, "&")
    .replace(/^[•\t\-\s*]+/, "")
    .replace(/[\t\r\n]+/g, " ")
    .replace(/\s+/g, " ")
    .trim();
  clean = clean.replace(/^[-,.\s]+|[-,.\s]+$/g, "");
  return clean;
}

/**
 * Formats a degree title with its awarding institution / college, avoiding duplicate university mentions
 */
export function formatDegreeWithInstitution(degree: string, institution?: string | null): string {
  const cleanDeg = cleanDegreeName(degree);
  const cleanUni = cleanInstitutionName(institution);
  if (!cleanDeg && !cleanUni) return "";
  if (!cleanUni) return cleanDeg;
  if (!cleanDeg) return cleanUni;

  const degLower = cleanDeg.toLowerCase();
  const uniLower = cleanUni.toLowerCase();
  if (degLower.includes(uniLower)) {
    return cleanDeg;
  }

  return `${cleanDeg} (${cleanUni})`;
}

/**
 * Resolves faculty qualification strictly according to database fields:
 * - Shows "Ph.D." ONLY if phd.status is explicitly "Awarded".
 * - For "Pursuing" or "Not Applicable" faculty: shows Post Graduation (PG) degree, or falls back to UG degree.
 * - Always appends College / University name after the degree if available: e.g. "Ph.D. (University of Kota)",
 *   "MA (Economics) (S V UNIVERSITY)", or "M.Tech (CSE) (Bapatla Engineering College)".
 * - Falls back to official faculty records if degree fields in the API database are blank.
 */
export function resolveFacultyQualification(
  f: {
    _id?: string;
    id?: string;
    phd?: APIPhd;
    pg?: APIEducationDegree;
    ug?: APIEducationDegree;
    fullName?: string;
    name?: string;
    qualification?: string;
  },
  fallbackQualification?: string
): string {
  const phdStatus = (f.phd?.status || "").trim().toLowerCase();
  const isPhdAwarded = phdStatus === "awarded";

  // Pre-match official faculty record if candidate ID or Name matches
  const candidateId = f._id || f.id;
  const cleanName = cleanFacultyName(f.fullName || f.name || "").replace(/^Dr\.?\s*/i, "").trim().toLowerCase();
  const officialMatch = (officialFacultyList as any[]).find((o) => {
    if (candidateId && o.dbId === candidateId) return true;
    const oName = cleanFacultyName(o.name || "").replace(/^Dr\.?\s*/i, "").trim().toLowerCase();
    const oDbName = cleanFacultyName(o.dbFullName || "").replace(/^Dr\.?\s*/i, "").trim().toLowerCase();
    return (cleanName && oName === cleanName) || (cleanName && oDbName === cleanName);
  });

  if (isPhdAwarded) {
    let uni = cleanInstitutionName(f.phd?.university);
    if (!uni && officialMatch?.qualification) {
      const match = officialMatch.qualification.match(/\(([^)]+)\)/);
      if (match && match[1]) {
        uni = cleanInstitutionName(match[1]);
      }
    }
    return uni ? `Ph.D. (${uni})` : "Ph.D.";
  }

  const isPursuing = phdStatus === "pursuing";

  // Ph.D. institution where the faculty member is pursuing their doctorate
  const phdUni = cleanInstitutionName(f.phd?.university);

  // Post Graduation (PG) degree and college
  const pgDegree = cleanDegreeName(f.pg?.degree);
  const pgUni = cleanInstitutionName(
    f.pg?.university || f.pg?.school || f.pg?.board || (f.pg as any)?.college || (f.pg as any)?.institute
  );

  // Under Graduation (UG) degree and college
  const ugDegree = cleanDegreeName(f.ug?.degree);
  const ugUni = cleanInstitutionName(
    f.ug?.university || f.ug?.school || f.ug?.board || (f.ug as any)?.college || (f.ug as any)?.institute
  );

  // 1. For Pursuing: show PG/UG course and their Ph.D. college (fallback to PG/UG college if phd.university is empty)
  // 2. For Not Applicable: show PG/UG course and their last graduation college (PG college, or UG college)
  const targetDegree = pgDegree || ugDegree;
  const targetCollege = isPursuing
    ? (phdUni || pgUni || ugUni)
    : (pgUni || ugUni);

  if (targetDegree) {
    return formatDegreeWithInstitution(targetDegree, targetCollege);
  }

  // 3. Fallback to Official Faculty List qualification
  if (officialMatch?.qualification) {
    let qual = officialMatch.qualification.trim();
    if (isPursuing) {
      qual = qual.replace(/,\s*\(\s*ph\.?d\.?\s*\)/gi, "")
                 .replace(/\(\s*ph\.?d\.?\s*\)/gi, "")
                 .replace(/\s+/g, " ")
                 .trim();
      if (phdUni) {
        const baseDegMatch = qual.match(/^([^(]+)/);
        const baseDeg = baseDegMatch ? cleanDegreeName(baseDegMatch[1]) : qual;
        if (baseDeg) {
          return formatDegreeWithInstitution(baseDeg, phdUni);
        }
      }
    }
    if (qual && qual !== "M.Tech / M.Sc") {
      return qual;
    }
  }

  // 4. Fallback if explicitly provided
  if (fallbackQualification && fallbackQualification !== "M.Tech / M.Sc") {
    let qual = fallbackQualification.trim();
    if (isPursuing) {
      qual = qual.replace(/,\s*\(\s*ph\.?d\.?\s*\)/gi, "")
                 .replace(/\(\s*ph\.?d\.?\s*\)/gi, "")
                 .replace(/\s+/g, " ")
                 .trim();
      if (phdUni) {
        const baseDegMatch = qual.match(/^([^(]+)/);
        const baseDeg = baseDegMatch ? cleanDegreeName(baseDegMatch[1]) : qual;
        if (baseDeg) {
          return formatDegreeWithInstitution(baseDeg, phdUni);
        }
      }
    }
    return qual;
  }

  return "";
}

export function apiFacultyToFacultyMember(f: APIFacultyMember, staticImageFallback?: string): FacultyMember {
  const deptKey = mapApiDeptToDeptKey(f.department?.code, f.department?.name);
  const subDept = deptKey === "bsh" ? getBshSubDepartment(f.department?.code, f.department?.name) : undefined;
  const qualification = resolveFacultyQualification(f);
  const name = cleanFacultyName(f.fullName);

  const isPhdAwarded = (f.phd?.status || "").trim().toLowerCase() === "awarded";
  const isPhdPursuing = (f.phd?.status || "").trim().toLowerCase() === "pursuing";

  return {
    name,
    designation: f.designation,
    qualification,
    email: f.email,
    // Strictly only display profile photo if available in the database; no alternative static fallbacks
    image: getFacultyPhotoUrl(f.profilePhoto) || undefined,
    subDepartment: subDept,
    profileUrl: `/department/${deptKey}/faculty/${slugifyFaculty(name)}`,
    teamDisplayOrder: f.teamDisplayOrder,
    institutionCadre: f.institutionCadre,
    profile: {
      researchAreas: f.specialization?.join(", "),
      certifications: f.certifications?.map((c) => ({
        title: c.name || c.title || "",
        issuingAuthority: c.issuingAuthority || c.issuingOrganization || "",
        year: c.year !== null && c.year !== undefined && String(c.year).trim() !== "" ? String(c.year) : (c.issueDate ? String(c.issueDate) : ""),
      })),
      publications: f.publications?.map((p) => ({
        title: p.title || "",
        year: p.publicationDate ? new Date(p.publicationDate).getFullYear().toString() : "",
        index: p.journalOrConferenceName || "Journal",
      })),
      education: [
        ...(isPhdAwarded
          ? [{
              degree: "Ph.D.",
              specializatio: f.phd?.topic || "",
              university: f.phd?.university || "",
              year: String(f.phd?.yearOfAward || ""),
            }]
          : (isPhdPursuing && (f.phd?.topic || f.phd?.university)
            ? [{
                degree: "Ph.D. (Pursuing)",
                specializatio: f.phd?.topic || "",
                university: f.phd?.university || "",
                year: "Pursuing",
              }]
            : [])),
        ...(f.pg?.degree
          ? [{
              degree: f.pg.degree,
              specializatio: (f.pg as any).specialization || "",
              university: f.pg.university || "",
              year: String(f.pg.yearOfPassing || ""),
            }]
          : []),
        ...(f.ug?.degree
          ? [{
              degree: f.ug.degree,
              specializatio: (f.ug as any).specialization || "",
              university: f.ug.university || "",
              year: String(f.ug.yearOfPassing || ""),
            }]
          : []),
      ],
    },
  };
}

/**
 * Converts an API faculty record into a rich FacultyProfile with structured sections
 */
export function apiFacultyToFacultyProfile(f: APIFacultyMember): FacultyProfile {
  const sections: FacultySection[] = [];

  // 1. Educational Qualifications Section
  const eduRows: Record<string, string>[] = [];
  const isPhdAwarded = (f.phd?.status || "").trim().toLowerCase() === "awarded";
  const isPhdPursuing = (f.phd?.status || "").trim().toLowerCase() === "pursuing";

  if (isPhdAwarded) {
    const isDrPadma = f.fullName.toLowerCase().includes("padma");
    eduRows.push({
      "Degree / Program": "Ph.D.",
      "Topic / Specialization": f.phd?.topic || (isDrPadma ? "Computer Science and Engineering" : "-"),
      "University / Institution": f.phd?.university || (isDrPadma ? "Bharathiar University" : "-"),
      "Year / Status": f.phd?.yearOfAward ? String(f.phd.yearOfAward) : "Awarded",
    });
  } else if (isPhdPursuing && (f.phd?.topic || f.phd?.university)) {
    eduRows.push({
      "Degree / Program": "Ph.D. (Pursuing)",
      "Topic / Specialization": f.phd?.topic || "-",
      "University / Institution": f.phd?.university || "-",
      "Year / Status": "Pursuing",
    });
  }

  if (f.pg?.degree) {
    eduRows.push({
      "Degree / Program": cleanDegreeName(f.pg.degree),
      "Topic / Specialization": (f.pg as any).specialization || "-",
      "University / Institution": cleanInstitutionName(f.pg.university || f.pg.school) || "-",
      "Year / Status": f.pg.yearOfPassing ? String(f.pg.yearOfPassing) : (f.pg.percentage ? `${f.pg.percentage}%` : "-"),
    });
  }
  if (f.ug?.degree) {
    eduRows.push({
      "Degree / Program": cleanDegreeName(f.ug.degree),
      "Topic / Specialization": (f.ug as any).specialization || "-",
      "University / Institution": cleanInstitutionName(f.ug.university || f.ug.school) || "-",
      "Year / Status": f.ug.yearOfPassing ? String(f.ug.yearOfPassing) : (f.ug.percentage ? `${f.ug.percentage}%` : "-"),
    });
  }
  if (eduRows.length === 0 && qualification) {
    eduRows.push({
      "Degree / Program": qualification,
      "Topic / Specialization": "-",
      "University / Institution": "-",
      "Year / Status": "-",
    });
  }
  if (eduRows.length > 0) {
    sections.push({
      title: "Details of Educational Qualification",
      content: eduRows,
    });
  }

  // 2. Specialization & Research Areas
  if (f.specialization && f.specialization.length > 0) {
    sections.push({
      title: "Research Areas / Specialization",
      content: f.specialization,
    });
  }

  // 3. Publications Section
  if (f.publications && f.publications.length > 0) {
    const pubRows: Record<string, string>[] = f.publications.map((p, idx) => {
      const year = p.publicationDate ? new Date(p.publicationDate).getFullYear().toString() : "-";
      return {
        "S.No": String(idx + 1),
        "Title of Publication": p.title || "-",
        Type: p.type || "Journal",
        "Journal / Conference": p.journalOrConferenceName || "-",
        Year: year,
        DOI: p.doiUrl || "-",
        Citations: p.citationCount !== undefined ? String(p.citationCount) : "-",
      };
    });

    sections.push({
      title: "Publication Details",
      content: pubRows,
    });
  }

  // 4. Academic Administration Roles
  if (f.academicAdministrationRoles && f.academicAdministrationRoles.length > 0) {
    const roleRows: Record<string, string>[] = f.academicAdministrationRoles.map((r, idx) => ({
      "S.No": String(idx + 1),
      "Role / Portfolio": r.roleTitle || "-",
      Level: r.level || "-",
      Status: r.isCurrentlyHolding ? "Currently Holding" : "Completed",
    }));

    sections.push({
      title: "Academic & Administrative Roles",
      content: roleRows,
    });
  }

  // 5. Previous Employment History
  if (f.previousEmployment && f.previousEmployment.length > 0) {
    const empRows: Record<string, string>[] = f.previousEmployment.map((e, idx) => ({
      "S.No": String(idx + 1),
      Organization: e.organization || "-",
      Designation: e.designation || "-",
      "Employment Type": e.employmentType || "Full-Time",
      Period: e.startDate ? new Date(e.startDate).getFullYear().toString() : "-",
    }));

    sections.push({
      title: "Previous Employment & Experience",
      content: empRows,
    });
  }

  // 6. Subjects Taught
  if (f.subjectsTaught && f.subjectsTaught.length > 0) {
    const subRows: Record<string, string>[] = f.subjectsTaught.map((s, idx) => ({
      "S.No": String(idx + 1),
      Subject: s.name || "-",
      "Program Level": s.programLevel || "-",
      Semester: s.semester || "-",
      Year: String(s.year || "-"),
    }));

    sections.push({
      title: "Subjects Taught",
      content: subRows,
    });
  }

  // 7. Laboratories Handled
  if (f.laboratoriesHandled && f.laboratoriesHandled.length > 0) {
    const labRows: Record<string, string>[] = f.laboratoriesHandled.map((l, idx) => ({
      "S.No": String(idx + 1),
      Laboratory: l.name || "-",
      "Program Level": l.programLevel || "-",
      Semester: l.semester || "-",
      Year: String(l.year || "-"),
    }));

    sections.push({
      title: "Laboratories Handled",
      content: labRows,
    });
  }

  // 8. Certifications
  if (f.certifications && f.certifications.length > 0) {
    const certRows: Record<string, string>[] = f.certifications.map((c, idx) => ({
      "S.No": String(idx + 1),
      "Certification / Course Name": c.name || c.title || "-",
      "Issuing Authority / Organization": c.issuingAuthority || c.issuingOrganization || "-",
      "Year of Award": c.year !== null && c.year !== undefined && String(c.year).trim() !== "" ? String(c.year) : (c.issueDate ? String(c.issueDate) : "-"),
    }));

    sections.push({
      title: "Certifications",
      content: certRows,
    });
  }

  const name = cleanFacultyName(f.fullName);
  const qualification = resolveFacultyQualification(f);
  return {
    name,
    designation: f.designation,
    qualification,
    email: f.email,
    // Strictly only display profile photo if available in the database; no alternative static fallbacks
    image: getFacultyPhotoUrl(f.profilePhoto) || undefined,
    officeAddress: `Department of ${f.department?.name || "Engineering"}, MITS Madanapalle`,
    sections,
  };
}

const CACHE_KEY = "mits_faculty_api_cache_v8";
const CACHE_TIME_KEY = "mits_faculty_api_cache_time_v8";
const isLocalEnv = typeof window !== "undefined" && (window.location.hostname === "localhost" || window.location.hostname === "127.0.0.1");
const CACHE_TTL_MS = isLocalEnv ? 1000 * 5 : 1000 * 15; // 15s max cache TTL ensures live CMS updates reflect almost immediately without stale cache

/**
 * Orders faculty members strictly by API teamDisplayOrder ascending (where present),
 * with secondary fallback to alphabetical order by clean name for unset members.
 */
export function compareFacultyByApiOrder(
  a: { teamDisplayOrder?: number; fullName?: string; name?: string },
  b: { teamDisplayOrder?: number; fullName?: string; name?: string }
): number {
  const orderA = a.teamDisplayOrder;
  const orderB = b.teamDisplayOrder;

  const hasOrderA = typeof orderA === "number" && !isNaN(orderA);
  const hasOrderB = typeof orderB === "number" && !isNaN(orderB);

  if (hasOrderA && hasOrderB) {
    if (orderA !== orderB) return orderA - orderB;
  } else if (hasOrderA && !hasOrderB) {
    return -1;
  } else if (!hasOrderA && hasOrderB) {
    return 1;
  }

  const nameA = cleanFacultyName(a.fullName || a.name || "").toLowerCase();
  const nameB = cleanFacultyName(b.fullName || b.name || "").toLowerCase();
  return nameA.localeCompare(nameB);
}

/**
 * Determines whether a faculty record represents teaching faculty (true) or non-teaching staff (false).
 * Enforces the strict constraint that only teaching faculty are displayed on the website.
 * Filters out administrative, technical support, clerical, attendant, and other non-teaching personnel.
 */
export function isTeachingFaculty(
  f?: {
    fullName?: string;
    name?: string;
    designation?: string;
    department?: { code?: string; name?: string };
    facultyType?: string;
    staffType?: string;
    type?: string;
    category?: string;
    cadre?: string;
    isTeaching?: boolean;
    isTeachingStaff?: boolean;
  } | null
): boolean {
  if (!f) return false;

  // 1. Explicit boolean or type flags from live API if present
  const anyF = f as any;
  if (anyF.isTeaching === false || anyF.isTeachingStaff === false) {
    return false;
  }

  const explicitType = (
    anyF.facultyType ||
    anyF.staffType ||
    anyF.type ||
    anyF.category ||
    anyF.cadre ||
    ""
  )
    .toString()
    .trim()
    .toLowerCase();

  if (
    explicitType === "non-teaching" ||
    explicitType === "non_teaching" ||
    explicitType === "non teaching" ||
    explicitType === "administrative" ||
    explicitType === "admin" ||
    explicitType === "support" ||
    explicitType === "staff"
  ) {
    return false;
  }

  // 2. Department check: non-academic administrative departments
  const deptCode = (f.department?.code || "").toUpperCase().trim();
  const deptName = (f.department?.name || "").toLowerCase().trim();

  if (
    deptCode === "ADMIN" ||
    deptCode === "CTO" ||
    deptName.includes("central administration") ||
    deptName.includes("cto office") ||
    deptName.includes("administrative office")
  ) {
    return false;
  }

  // 3. Designation check: known non-teaching, administrative, and support designations
  const desig = (f.designation || "").trim().toLowerCase();
  if (!desig) return false;

  const nonTeachingPatterns = [
    /\battender\b/i,
    /\bpeon\b/i,
    /\bsoftware developer\b/i,
    /\btechnology officer\b/i,
    /\bcto\b/i,
    /\badministration\b/i,
    /\badmin\b/i,
    /\bhr\b/i,
    /\bhuman resources\b/i,
    /\bclerk\b/i,
    /\baccountant\b/i,
    /\boffice assistant\b/i,
    /\blab assistant\b/i,
    /\btechnician\b/i,
    /\bdriver\b/i,
    /\bsecurity\b/i,
  ];

  for (const pattern of nonTeachingPatterns) {
    if (pattern.test(desig)) {
      return false;
    }
  }

  return true;
}

/**
 * Sanitizes faculty names in a list to prevent trailing 'a' artifacts and normalize known discrepancies
 */
export function sanitizeFacultyList(list: APIFacultyMember[]): APIFacultyMember[] {
  return list
    .map((f) => {
      let fullName = cleanFacultyName(f.fullName);
      let designation = f.designation;
      let phd = f.phd;
      let department = f.department;
      let profilePhoto = f.profilePhoto
        ? f.profilePhoto
            .replace(/^(?:https?:)?\/\/(?:127\.0\.0\.1|localhost):5005/i, "")
            .replace(/^(?:127\.0\.0\.1|localhost):5005/i, "")
            .replace(/(?:127\.0\.0\.1|localhost):5005/gi, "")
        : undefined;

      const lowerName = fullName.toLowerCase();
      const email = (f.email || "").toLowerCase().trim();

      // 1. Mr. Sri Ramakrishna V.G - officially in Computer Science & Engineering (AI & ML) (AIML)
      if (f._id === "6af7f981529beb441e315bb6" || email === "sriramakrishnavg@mits.ac.in" || lowerName.includes("sri ramakrishna")) {
        fullName = "Mr. Sri Ramakrishna V.G";
        designation = "Assistant Professor";
        department = { _id: "60d5ecb8b392d700153ee205", code: "CSE-AIML", name: "COMPUTER SCIENCE AND ENGINEERING (ARTIFICIAL INTELLIGENCE AND MACHINE LEARNING)" };
        profilePhoto = "/uploads/profile/file-Sriram_Photo-1794821926882-600567835.jpeg";
      }

      // 2. Dr. S. Padma - HOD of CSE (AI & ML), Ph.D. Awarded
      if (f._id === "6a8cffde4a60b7dd6ea7a267" || email === "drpadmas@mits.ac.in" || lowerName === "dr. padma s" || lowerName === "dr padma s" || lowerName === "dr. s. padma") {
        fullName = "Dr. S. Padma";
        designation = "HOD";
        phd = {
          ...phd,
          status: "Awarded",
          university: phd?.university || "Bharathiar University",
          topic: phd?.topic || "Computer Science and Engineering"
        };
        if (!profilePhoto) {
          profilePhoto = "/uploads/profile/profilePhoto-Padma_New-1792666985204-227744666.jpeg";
        }
      }

      // 3. Dr. V. Chandra Sekhar - Professor of Practice & Head of Technical Training in CSE (AI & ML)
      if (f._id === "6a8d01124a60b7dd6ea7a347" || email === "chandrasekharvo@mits.ac.in" || (lowerName === "chandra sekhar" && (f.department?.code === "CSE-AIML" || f.department?.code === "AIML"))) {
        fullName = "Dr. V. Chandra Sekhar";
        designation = "Professor of Practice & Technical Training - Head";
        profilePhoto = "/uploads/profile/profilePhoto-Chandra_Sekhar-1794564920291-288016395.png";
        phd = {
          ...phd,
          status: "Awarded",
          university: phd?.university || "IIIT SriCity",
          topic: phd?.topic || "Online Signature Verification Techniques"
        };
      }

      // 4. Mr. K. Chandra Sekhar - Assistant Professor in CSE (AI)
      if (f._id === "6a8d00914a60b7dd6ea7a2e7" || email === "kchandrasekhar@mits.ac.in" || (lowerName === "chandra sekhar k" || (lowerName === "chandra sekhar" && f.department?.code === "CSE-AI"))) {
        fullName = "Mr. K. Chandra Sekhar";
        designation = "Assistant Professor";
        profilePhoto = "/uploads/profile/profilePhoto-Chandra_Sekhar-1793781204671-891013801.JPG";
      }

      // 5. Dr. E. Sandhya - Assistant Professor in CSE (AI & ML), latest faculty management system photo
      if (f._id === "6a8d00964a60b7dd6ea7a2eb" || email === "drsandhyae@mits.ac.in" || lowerName === "dr e sandhya" || lowerName === "dr. e. sandhya" || lowerName === "dr. sandhya. e") {
        fullName = "Dr. E. Sandhya";
        designation = "Assistant Professor";
        profilePhoto = "/uploads/profile/profilePhoto-Sandhya-1794564968468-745776374.JPG";
        phd = { ...phd, status: "Awarded" };
      }

      // 6. Dr. Simadri Badatya - Assistant Professor in ECE
      if (f._id === "6a8cfa21deb7302af99f2e12" || email === "drsimadrib@mits.ac.in" || lowerName.includes("simadri badatya")) {
        fullName = "Dr. Simadri Badatya";
        if (designation === "Designation-1" || !designation) {
          designation = "Assistant Professor";
        }
      }

      // 7. Dr. R. Saravana Kumar - Assistant Professor in EEE
      if (f._id === "6a8cf9b4deb7302af99f2dc0" || email === "saravanakumarr@mits.ac.in" || lowerName.includes("saravanakumar")) {
        fullName = "Dr. R. Saravana Kumar";
        if (designation === "Academic" || !designation) {
          designation = "Assistant Professor";
        }
      }

      // 8. Dr. R. Sandeep Kumar - Assistant Professor in CSE-CS
      if (f._id === "6a8d01374a60b7dd6ea7a361" || email === "drsandeepkumarr@mits.ac.in" || lowerName.includes("sandeep kumar r")) {
        fullName = "Dr. R. Sandeep Kumar";
        if (designation === "Assistant Director" || !designation) {
          designation = "Assistant Professor";
        }
      }

      // 9. Dr. V. Sai Kumar - Assistant Professor in ECE & Controller of Examination
      if (f._id === "6ad9f19f24f8be8ef5032d3e" || email === "saikumarv@mits.ac.in" || lowerName.includes("sai kumar v")) {
        fullName = "Dr. V. Sai Kumar";
        if (designation === "Controller of Examination" || !designation) {
          designation = "Assistant Professor & Controller of Examination";
        }
      }

      return {
        ...f,
        fullName,
        designation,
        phd,
        department,
        profilePhoto,
      };
    })
    .filter(isTeachingFaculty);
}

/**
 * Returns immediate initial faculty dataset for 0ms page rendering
 */
export function getInitialFacultyData(): APIFacultyMember[] {
  if (fallbackData && Array.isArray((fallbackData as APIFacultyResponse).data)) {
    return sanitizeFacultyList((fallbackData as APIFacultyResponse).data);
  }
  return [];
}

/**
 * Fetches all faculty profiles from the live API with caching and fallback
 */
export async function fetchFacultyProfiles(forceRefresh = false): Promise<APIFacultyMember[]> {
  // 1. Check client-side localStorage cache if available
  if (!forceRefresh && typeof window !== "undefined") {
    try {
      const cached = localStorage.getItem(CACHE_KEY);
      const cacheTime = localStorage.getItem(CACHE_TIME_KEY);
      if (cached && cacheTime && Date.now() - parseInt(cacheTime, 10) < CACHE_TTL_MS) {
        const parsed = JSON.parse(cached) as APIFacultyMember[];
        if (Array.isArray(parsed) && parsed.length > 0) {
          return sanitizeFacultyList(parsed);
        }
      }
    } catch {
      // ignore storage access error
    }
  }

  // 2. Determine fetch endpoint (local dev proxy vs production server-side proxy) with cache-busting
  // No API key is stored in or sent from the browser; the server-side proxy attaches x-api-key securely.
  const isLocal = typeof window !== "undefined" && (window.location.hostname === "localhost" || window.location.hostname === "127.0.0.1");
  const baseEndpoint = isLocal ? "/faculty-api/v1/faculty/public-profiles" : FACULTY_API_URL;
  const endpoint = `${baseEndpoint}${baseEndpoint.includes("?") ? "&" : "?"}_t=${Date.now()}`;

  const saveAndReturn = (list: APIFacultyMember[]): APIFacultyMember[] => {
    const cleaned = sanitizeFacultyList(list);
    if (typeof window !== "undefined") {
      try {
        localStorage.setItem(CACHE_KEY, JSON.stringify(cleaned));
        localStorage.setItem(CACHE_TIME_KEY, String(Date.now()));
      } catch {
        // storage limit or disabled
      }
    }
    return cleaned;
  };

  try {
    const controller = new AbortController();
    // 4.5s timeout prevents sluggish UI when origin database is experiencing latency
    const timeoutId = setTimeout(() => controller.abort(), 4500);

    const res = await fetch(endpoint, {
      method: "GET",
      cache: "no-store",
      headers: {
        Accept: "application/json",
      },
      signal: controller.signal,
    });

    clearTimeout(timeoutId);

    if (res.ok) {
      const json = (await res.json()) as APIFacultyResponse;
      if (json.success && Array.isArray(json.data) && json.data.length > 0) {
        return saveAndReturn(json.data);
      }
    }
  } catch {
    // Proxy request failed or timed out, continue to static synced JSON / bundled fallback
  }

  // 3. Fallback to CI build-synced static snapshot (if generated via GitHub Actions secret)
  if (typeof window !== "undefined") {
    try {
      const baseUrl = import.meta.env.BASE_URL || "/";
      const staticRes = await fetch(`${baseUrl.replace(/\/$/, "")}/data/faculty-profiles.json?_t=${Date.now()}`, {
        cache: "no-store",
        signal: AbortSignal.timeout(3000),
      });
      if (staticRes.ok) {
        const json = (await staticRes.json()) as APIFacultyResponse;
        if (json.success && Array.isArray(json.data) && json.data.length > 0) {
          return saveAndReturn(json.data);
        }
      }
    } catch {
      // Static snapshot not present or unreachable
    }
  }

  // 4. Fallback to bundled fallback snapshot
  return getInitialFacultyData();
}
