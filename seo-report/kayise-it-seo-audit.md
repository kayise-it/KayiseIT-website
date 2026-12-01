# KAYISE IT — SEO and digital sales audit

**Site audited:** https://kayiseit.com  
**Company:** KAYISE IT (registration 2015/184122/07), 39B Brown Street, Mbombela / Nelspruit, South Africa  
**Audit date:** 27 October 2026  
**Method:** Live HTML crawl of public URLs, workspace source review, and public web search. Search volumes, Domain Rating, backlink counts, Core Web Vitals lab scores, and Google Business review counts were **not** available from a verified source and are marked **UNVERIFIED**.

Code changes in Phase 5 are proposals only. Nothing in this audit was applied to the site.

---

## 1. Executive summary — top 10 actions by expected sales impact

KAYISE IT already has proof a buyer can use: named work (My Gig Guide, NDS Academy, Child Welfare Nelspruit, Unisa Enterprise & NYDA), a physical office, WhatsApp, and a contact form. The site does not turn that proof into rankings or quotes. Most indexable pages share the title `Kayise IT` and one generic meta description. There is no canonical URL, so Google is already showing both `http://` and `www` copies. Microsoft official-partner status is **not** visible on the site and **not** in Microsoft’s public South Africa training-partner list. Competitors publish prices, city pages, and review profiles. KAYISE IT publishes none of those.

| Rank | Action | Why it sells | Impact | Effort |
|---|---|---|---|---|
| 1 | Wire real title tags and meta descriptions into the layout, then rewrite the service pages | Buyers searching “website development South Africa” or “Microsoft Office training” never see KAYISE IT’s offer in the result. The Blade files set titles that the layout never prints. | H | L |
| 2 | Let visitors request a quote without creating an account, and publish package prices | `quote-form` requires login. Torque IT and Netgen show prices. A visitor who cannot see a number or send a brief leaves. | H | M |
| 3 | Force one host: `https://kayiseit.com`, with canonical tags | Search results already mix `http://kayiseit.com`, `http://www.kayiseit.com`, and `https://kayiseit.com`. Rankings and links are split. | H | L |
| 4 | Put one H1 and one offer on the homepage, pointed at software, web, and training | The homepage has no H1. The first heading is “Software, web, and IT support from Nelspruit”, which hides Johannesburg, national, and international buyers. | H | L |
| 5 | Claim and complete a Google Business Profile, and make the name, address, and phone identical everywhere | The public address is written two ways (Office 2 vs Suite 2; Nelspruit vs Mbombela). No Google Business Profile was found in search. Local calls will not start until this is consistent. | H | L |
| 6 | Publish the Microsoft training offer honestly | The public Microsoft directory does not list KAYISE IT. The live site sells Office productivity training, not official Microsoft course codes. Either enrol and show MCT proof, or sell practical training without a partner badge. A false badge will lose enterprise buyers. | H | H |
| 7 | Turn the five case studies into sales pages with a quote button | Outcomes already on the homepage (registrations roughly doubled, 500+ students, 99.9% uptime, 300 youth certified) are the strongest sales assets and are under-linked and under-titled. | H | M |
| 8 | Add four city pages and three international pages only where delivery is real | Johannesburg, Pretoria, Durban, and Cape Town pages do not exist. UK and US buyers have no page, currency, or timezone. Do not publish a city page unless on-site or live-online delivery is true. | H | M |
| 9 | Open a Clutch profile and ask the five named clients for a public review | Clutch’s South Africa developer list (updated 26 Oct 2026) ranks CubeZoo, Warp Development, and SIVOXI. KAYISE IT is absent. International software buyers shortlist there. | H | M |
| 10 | Track quote, WhatsApp, and call clicks in GA4, then noindex login and the dashboard | GA4 `G-HJTS8XQSPF` is installed. No thank-you event or call tracking was found in the public templates. `/login` is disallowed in robots.txt but has no `noindex`, and it is linked from quote flows. | M | L |

**30-day sales target (baselines UNVERIFIED until GA4 is exported):** one canonical host, unique titles on every URL in the sitemap, a public quote form, a verified Google Business Profile, and at least 10 tracked enquiries (form + WhatsApp + call).

---

## 2. Phase 1 — Deep research

### 2.1 How the crawl was done

On 27 October 2026 a crawler requested public URLs on `https://kayiseit.com` and extracted the title, meta description, H1/H2, approximate visible word count (script and style removed), internal links, images, JSON-LD, and robots directives. Word counts are approximate. PageSpeed Insights returned HTTP 429, so lab performance scores are **UNVERIFIED**.

A first fetch of `https://kayiseit.com/sitemap.xml` returned **HTTP 500**. A later request the same day returned **HTTP 200** and 49 URLs. Treat the sitemap as intermittent until the 500 is reproduced and fixed.

### 2.2 Robots, sitemap, indexation controls

**robots.txt** (https://kayiseit.com/robots.txt), served as `text/plain`:

- `User-agent: *` / `Allow: /`
- Sitemap declared: `https://kayiseit.com/sitemap.xml`
- `Disallow`: `/dashboard`, `/profile`, `/checkout/`, `/student/`, `/my-applications/`, `/login`, `/register`, `/password/`, `/staff/register/`, `/lms/certification/success`, `/lms/certification/download`, `/email-preview/`

Disallow stops crawling. It does not guarantee de-indexation. None of the public pages crawled, including `/login` and `/register`, send a `noindex` robots meta tag or `X-Robots-Tag`.

The admin layout (`resources/views/admin/dashboard/layout.blade.php`) does print `noindex, nofollow`. The public layout does not. `AppLayout` accepts a `noindex` flag and `harambean.blade.php` sets it, but `resources/views/layouts/app.blade.php` never outputs `$metaNoindex`. Live `/harambean` therefore has **no** robots meta.

**Sitemap** (https://kayiseit.com/sitemap.xml), 49 URLs when the 200 response was returned. `lastmod` is missing on the static URLs. Not included, though they return HTTP 200: `/toolkit`, `/usina`, `/login`. Included despite a noindex *intent* in code: `/harambean`.

**Host variants all return HTTP 200 with the same homepage title, and no redirect:**

- https://kayiseit.com/
- http://kayiseit.com/
- https://www.kayiseit.com/
- http://www.kayiseit.com/

No `rel=canonical` was found on crawled pages. `.htaccess` rewrites trailing slashes and routes to `index.php`. It does not force HTTPS or a single host. Response headers on the homepage included `Server: Apache`, `X-Powered-By: PHP/8.3.36`, `Cache-Control: no-cache, private`. No `Strict-Transport-Security` header was present.

### 2.3 What search results showed

A `site:kayiseit.com` query in the research tool returned no rows. That is treated as a **tool limit**, not as proof of zero indexation, because ordinary queries returned these URLs:

| URL observed in search | Source |
|---|---|
| http://www.kayiseit.com/ | Web search, 27 Oct 2026 |
| https://kayiseit.com/services | Web search |
| https://kayiseit.com/contact (also http://www.kayiseit.com/contact) | Web search |
| https://kayiseit.com/training-skills | Web search |
| http://kayiseit.com/about | Web search |
| http://www.kayiseit.com/terms | Web search |
| http://kayiseit.com/privacy | Web search |
| https://kayiseit.com/services/tech-support (redirects to `/services/tech-support/small`) | Web search |

`/login` was **not** in the sampled results. It is still indexable if another site links to it, because the HTML has no `noindex`. `/dashboard` redirects to `/login` (HTTP 200 at the login URL).

### 2.4 Page inventory

Default description used below means this exact string, served on the majority of URLs:

> Welcome to KAYISE IT, a leading IT company specializing in software and web development, as well as providing 4IR skills training.

The contact Blade file in this workspace passes a custom description into `<x-app-layout>`. The live HTML still served the default. Clear compiled views and recheck before assuming the contact description is live.

| URL | Title (live) | Meta description | H1 | H2 (short) | Words (approx.) | Internal links (unique) | Issues |
|---|---|---|---|---|---|---|---|
| https://kayiseit.com/ | Kayise IT | Default | **None** | Software, web, and IT support from Nelspruit; Work we have finished; In-house products; Delivering Measurable Business Impact; Tools we work with; UMP Vice-Chancellor Inauguration | 677 | 26 | No H1. Title ignores the offer. Lightbox image alt is a JavaScript expression, not a description. |
| https://kayiseit.com/about | Kayise IT | Default | About KAYISE IT | IT delivery that funds skills; The team behind the work; What we aim for; Work, training, and community; Who we build with; Ready to work with us? | 458 | 19 | Intended title in Blade is never printed. Staff photo `Staff/thando_hlophe/profile.jpg` has no alt. |
| https://kayiseit.com/contact | Contact KAYISE IT \| Mbombela | Default (live) | Contact Us | Get in touch | 237 | 19 | Title is the one public page that passes `title` correctly. Address line differs from the footer. |
| https://kayiseit.com/services | Kayise IT | Default | Training and Technology Services | Skills training and digital services; What We Offer; Software Development; Web Development; IT Consulting; Tech Support; 4IR Skills Training; Cloud Hosting Services; Data Backup & Recovery; Networking; Automation Transformation; Why Choose KAYISE IT…; Ready to Accelerate…; Amazing Clients | 639 | 27 | Intended title in `services.blade.php` is not printed. Mixes training and enterprise claims. |
| https://kayiseit.com/training-skills | Kayise IT | Default | **Two:** Training & Skills; Skills Training Courses for Schools and TVET Colleges | ICT Skills Training; Build a Drone Course; Microsoft Office Training; Computer Productivity; Cyber Security Training; Entrepreneurship Training; Partner With KAYISE IT… | 352 | 19 | Two H1s. Blade title is not printed. |
| https://kayiseit.com/gallery | Project and event gallery \| KAYISE IT | Default | Our Gallery | none | 460 | 72 | Title works (passed as a prop). Description does not. |
| https://kayiseit.com/career-mapping | Career mapping and digital career pathways \| KAYISE IT | Default | **Two:** Career Mapping; Find your ICT career path in 3 clicks | Find your fit; Choose your path; Why ICT in South Africa?; Not sure where to start? | 437 | 28 | Useful intent, generic description. |
| https://kayiseit.com/opportunities | Kayise IT | Default | We are looking for the Best of the Best | Available Internship Programs | 194 | 20 | Thin. |
| https://kayiseit.com/programs | Programmes \| KAYISE IT | Default | Programmes | Available programmes | 176 | 20 | Thin. |
| https://kayiseit.com/announcements | Kayise IT | Default | Announcements | none | 164 | 19 | Thin. Blade title not printed. |
| https://kayiseit.com/case-studies | Kayise IT | Default | Case studies | My Gig Guide | 231 | 24 | Controller passes a custom title and description. The view does not forward them to `<x-app-layout>`, so they are discarded. One image had an empty alt. |
| https://kayiseit.com/case-studies/web-development-for-mygigguidecoza | Kayise IT | Default | MyGigGuide got a site that could handle real traffic | (body headings not fully extracted) | not counted | — | Same discarded meta. Strong H1, invisible in the title tag. |
| https://kayiseit.com/internship | Kayise IT | Default | 2024/2025 Internship Programme | Internship Programme | 152 | 20 | Year in the H1 is stale relative to the audit date. |
| https://kayiseit.com/events | Kayise IT | Default | Mandela Washington Fellowship | none | 166 | 19 | Title in Blade says “Home - Welcome to Kayise IT” and is also discarded. |
| https://kayiseit.com/drones | Kayise IT | Default | Drone Workshop 1 | Drone Workshop | 197 | 20 | Reads as an old event, not a course product. |
| https://kayiseit.com/harambean | KAYISE IT — Harambean Alliance Application Video | Default | KAYISE IT — Harambean Alliance Application Video | none | 155 | 19 | Code asks for noindex. Live HTML does not send it. Still in the sitemap. |
| https://kayiseit.com/lms/certification | Request Your Certificate | Default | Request Your Certificate | none | 247 | 19 | Utility page. Fine to keep indexable only if it has unique copy. |
| https://kayiseit.com/blogs | Kayise IT | Default | **Four**, including “Author: Mary Jane Doe/ Created at: 27 August 2023” | none | 186 | 20 | Placeholder author is hardcoded in `resources/views/blogs.blade.php` line 28. Multiple H1s. |
| https://kayiseit.com/blogs/displayblog/1 | Kayise IT | Default | 4IR Research Chair Symposium + Expo 2026 | — | not counted | — | ID URL, not a slug. Title/description generic. |
| https://kayiseit.com/terms | Kayise IT | Default | **None** | none extracted | 635 | 19 | No H1. |
| https://kayiseit.com/privacy | Kayise IT | Default | Privacy Policy | 12 numbered sections, including POPIA, cookies, Information Officer | 954 | 19 | Best-written page on the site. Blade title “Privacy Policy (POPIA) \| KAYISE IT” is not printed. |
| https://kayiseit.com/toolkit | KAYISE IT SMART Toolkit \| Student Workbook | Default | SMART Toolkit | Workbook coming soon | 156 | 19 | Not in the sitemap. H2 says the workbook is not ready. |
| https://kayiseit.com/login | KAYISE IT | **Empty** | none | none | ~10 | 3 | Guest layout has no description and no `noindex`. Robots.txt disallows it. |
| https://kayiseit.com/register | KAYISE IT | Empty | none | none | ~8 | 2 | Same as login. |
| https://kayiseit.com/usina | Kayise IT | Default | USINA Registration | — | not counted | — | Not in the sitemap. |
| https://kayiseit.com/services/software-development/small | Kayise IT | Default | Software Development | — | not counted | — | Tier URL. No public price found. “R92” in the HTML is a CSS class fragment, not a price. |
| https://kayiseit.com/services/web-development/small | Kayise IT | Default | Web Development | — | not counted | — | Same pattern. |
| https://kayiseit.com/careers/software-developer | Software Developer career path \| KAYISE IT | Default | Software Developer | — | not counted | — | Career-guide intent, generic description. |

**SEO landing pages** (all: title `Kayise IT`, default description, one H1 equal to the service name, one H2 “How We Deliver This Service”, about 226–238 words, 19 internal links, no schema). The Blade template sets a custom title inside `@section('meta')`, which the layout never yields:

- https://kayiseit.com/services/drone-building-course-south-africa
- https://kayiseit.com/services/ict-training-for-tvet-colleges
- https://kayiseit.com/services/4ir-skills-training
- https://kayiseit.com/services/cyber-security-training-south-africa
- https://kayiseit.com/services/microsoft-office-productivity-training
- https://kayiseit.com/services/website-development-south-africa
- https://kayiseit.com/services/it-consulting-south-africa

**Duplicate service URLs in the sitemap** (canonical conflict):

- `/services/4ir-skills-training` and `/services/4ir-skills-training/small`
- `/services/it-consulting-south-africa` and `/services/it-consulting/small`

Other tier URLs in the sitemap: `/services/software-development/small`, `/services/web-development/small`, `/services/tech-support/small`, `/services/cloud-hosting-services/small`, `/services/data-backup-recovery/small`, `/services/networking/small`, plus nine `/careers/{slug}` URLs and five `/case-studies/{slug}` URLs. Full list: https://kayiseit.com/sitemap.xml

### 2.5 On-page defects that explain the titles

`resources/views/layouts/app.blade.php` prints:

```blade
<title>{{ $metaTitle ?? config('app.name', 'Kayise IT') }}</title>
<meta name="description" content="{{ $metaDescription ?? 'Welcome to KAYISE IT...' }}">
```

`<x-app-layout>` only receives `metaTitle` when the page passes the `title` attribute. Pages such as `home.blade.php`, `about.blade.php`, `services.blade.php`, and `services/seo-landing.blade.php` set `$metaTitle` inside `@section('meta')`. The layout has no `@yield('meta')`, and a Blade component does not share those variables with the layout view. The controller for case studies does pass `metaTitle` with `->with()`, and the case-study views still open a bare `<x-app-layout>`, so those values are ignored.

There is no Open Graph, Twitter card, canonical, or hreflang in the public layout.

### 2.6 Schema, images, speed, mobile

- **Schema:** no `application/ld+json` on any crawled KAYISE IT URL. Torque IT, LGIT, Netgen, QA, Warp Development, and Melsoft Academy all returned JSON-LD on the pages fetched (Netcampus and HyperionDev did not).
- **Images:** homepage `<img>` tags had alt text, except a gallery lightbox whose alt is the literal string `images[selectedIndex] ? images[selectedIndex].url : ''`. About page: one staff photo without alt. Case-study index: one empty image. Blog cards use `alt="Blog Image"`.
- **Compression:** gzip is on when the client sends `Accept-Encoding`. Homepage HTML was about 19 KB gzip. Main JS `app-b63be908.js` was about 109 KB gzip. CSS is linked twice (`app-2214ee47.css` and `app-73168167.css` each appear twice) plus `ki-ui.css` and `style.css`.
- **Images weight:** `images/KayiseIT-Team.jpg` 110 KB, `images/landing-page/banner.jpeg` 125 KB, served without `Content-Encoding` (expected for already-compressed images). No WebP/AVIF check was completed across the library.
- **Mobile:** `<meta name="viewport" content="width=device-width, initial-scale=1">` is present. Tap-target and font-size scores are **UNVERIFIED** (PageSpeed Insights HTTP 429).
- **Render risk:** Google Analytics `G-HJTS8XQSPF` and reCAPTCHA load in the head of every public page, including pages that have no form. Admin pages also load the Tailwind CDN. That CDN was not on the public homepage HTML.

### 2.7 Online footprint

| Channel | What was verified | What was not |
|---|---|---|
| Website | https://kayiseit.com live, PHP 8.3, Apache | — |
| LinkedIn company | Footer links to https://www.linkedin.com/company/kayise-it/ . Fetch returned HTTP 200 and `<title>KAYISE IT \| LinkedIn</title>`. | Follower count. A third-party extract said 245 followers and a Poland office. **UNVERIFIED**. Do not use the Poland office in sales copy until someone confirms it. |
| Founder profile | https://linkedin.com/in/thando-hlophe-5846928b appears in search as Founder and Director, Nelspruit. The about page and privacy policy name Thando Hlophe as Founder / Information Officer. | Connection counts from the search extract are **UNVERIFIED**. |
| Facebook | Footer: https://www.facebook.com/KAYISEIT . Fetch redirected to that URL and returned HTTP 200. | Review count and follower count **UNVERIFIED** (page is client-rendered). |
| Instagram | Footer: https://instagram.com/kayiseit . Direct fetch returned HTTP 429. | Account activity **UNVERIFIED**. |
| X | https://x.com/kayise_it returned HTTP 200 and title `KAYISE IT (@KAYISE_IT) / X`. | Post frequency **UNVERIFIED**. |
| YouTube | Footer and contact page link https://www.youtube.com/channel/UCrAixDqFR92LBqC7OBF3Eqw . Fetch returned HTTP 200. | Subscriber and video counts **UNVERIFIED**. |
| Crunchbase | A data extract named https://www.crunchbase.com/organization/kayise-it . Fetch returned HTTP 403. | Listing **UNVERIFIED**. |
| Google Business Profile | No profile URL appeared in searches for the company plus Brown Street, Nelbro, Nelspruit, or Mbombela. | Profile existence **UNVERIFIED**. Treat as missing until it is opened in a Google account. |
| Microsoft training directory | https://learn.microsoft.com/en-us/credentials/support/partners lists South Africa partners: Adept Solutions, Cloudthat, CTU Training Solutions, Draca Investments, Fast Lane, Foster Melliar, IT Certification Academy, IT Learning Solutions, Koenig Solutions, LGIT Smart Solutions, MasterGrade IT, Mecer Inter-Ed, Netcampus, Think360, Torque IT. **KAYISE IT is not in that list.** | Internal partner status, if any, is **UNVERIFIED** in public sources. The live site does not claim “Microsoft Learning Partner” in the crawled copy. It sells Microsoft Office productivity training. |
| Clutch / GoodFirms / Microsoft Marketplace / Upwork | No KAYISE IT profile was returned. Clutch’s South Africa developer ranking was fetched: https://clutch.co/za/developers (ratings updated 26 Oct 2026). | Paid tools were not used, so a hidden profile is **UNVERIFIED**, not disproved. |
| Directories | RentechDigital’s Mpumalanga computer-consultant sample lists “KAYISE IT” with review count 1 and score 4. That page sells lead lists. It is **not** a verified Google review. https://rentechdigital.com/smartscraper/business-report-details/south-africa/list-of-computer-consultants-in-mpumalanga | — |
| Press | Homepage copy describes attendance at the University of Mpumalanga vice-chancellor inauguration (7 August 2026). No independent press article was found in search. | Press coverage **UNVERIFIED**. |
| Backlinks | No Ahrefs, Moz, or Search Console export was available. | Referring domains, Domain Rating, and anchor text **UNVERIFIED**. |

**NAP inconsistency on the site itself:**

- Footer pattern, repeated on crawled pages: “Office 2, 2nd Floor, 39b Brown St, Nelbro Building, Nelspruit, 1201”, phone +27 69 390 7862, info@kayiseit.com
- Contact page body: “Suite 2, 2nd Floor, Nelbro Building, 39B Brown Street, Mbombela”, info@kayiseit.co.za
- Privacy policy: 39B Brown Street, Mbombela, 1201, info@kayiseit.co.za, Information Officer Thando Hlophe

Pick one legal name, one street line, one city (Mbombela, with Nelspruit in the same sentence if needed), one phone, and one public email. Use them on the site, Google Business Profile, and LinkedIn.

### 2.8 Competitors

Selection rule: companies a buyer would plausibly compare for Microsoft-related training, custom software, or practical AI/youth training. Scores later in this report use the features observed on the URLs cited, not a backlink index.

#### South Africa (5)

**1. Torque IT** — https://torque-it.com/  
Vendor-authorised instructor-led training. Homepage title: “IT Courses & Certification Training South Africa | Torque IT”. Canonical present. JSON-LD present. H1: “South Africa’s Premier IT School & Certification Academy”. Microsoft fundamentals courses publish a price, for example Power Platform Fundamentals at **R4,200 excluding VAT**: https://torque-it.com/product/microsoft-power-platform-fundamentals/ . Dates, duration, and a book button are on the course page. Listed in Microsoft’s South Africa training-partner table.

**2. Netcampus** — https://www.netcampus.com/tech/microsoft and https://netcampus.com/bootcamps/view/ai-engineering  
Microsoft Learning Partner copy, 137+ Microsoft courses claimed on the Microsoft page, offices in Century City, Fourways, and Centurion with phone numbers. AI Engineering bootcamp is 12 months, aimed at recent matriculants, and names AZ-900, AI-900, AI-102, and DP-900. Homepage fetch did not show canonical or JSON-LD. Listed in the Microsoft directory.

**3. LGIT Smart Solutions** — https://www.lgitsmart.com/  
Title “Microsoft Training | LGIT Smart Solutions”. Canonical and JSON-LD present. Page states Microsoft Silver Learning Partner, MICT SETA accredited, B-BBEE Level 1, Bryanston address, and virtual plus on-site delivery. No meta description on the fetched HTML. Listed in the Microsoft directory.

**4. Netgen** — https://www.netgen.co.za/software-development-company-johannesburg/  
City landing page. Title “Custom Software Development Company Johannesburg | Netgen”. Canonical and JSON-LD present. Meta description includes prices: custom software from R150,000, apps from R120,000 excluding VAT. Address 280 Kent Avenue, Randburg, phone 011 781 0480, B-BBEE Level 2, “you own the code”. Separate offshore page: https://www.netgen.co.za/outsourced-software-development-south-africa/ argues SAST overlap with UK and EU hours.

**5. Melsoft Academy** — https://www.melsoftacademy.com/programme/ai-software-engineering  
Title “AI Software Engineering Bootcamp | South Africa”. Canonical, JSON-LD, and a meta description. Public price R49,999 with an early-bird figure, next cohort date, 100% online, seat count. This is the practical AI-training comparison, not a Microsoft partner.

**Also relevant, not in the five:** School of IT and Quest Computer Skills rank for “Microsoft Office courses Johannesburg” and publish prices (Quest: R1,990 for a 4-day Word/Excel/PowerPoint/Outlook course, Bedfordview — https://www.questcomputerskills.co.za/product-page/ms-office). They are the local Office-training SERP, and KAYISE IT does not appear in that result set.

#### International (5)

**1. QA (United Kingdom)** — https://www.qa.com/browse/partners/microsoft/  
Title “Microsoft Courses - Official Microsoft Training Partner - United Kingdom”. Canonical, JSON-LD, H1 “Microsoft Training”. Claims Microsoft’s largest UK learning partner and all six training-services designations. Phone on the page. Listed under United Kingdom on the Microsoft directory.

**2. New Horizons (global)** — https://www.newhorizons.com/find-training/microsoft-technical-training  
Describes itself as a Microsoft Gold Learning Partner, with private group training, virtual instructor-led training, and a retake guarantee. South African site https://newhorizons.co.za/ claims 900+ courses and a 4.8/5 instructor rating. Listed for multiple countries on the Microsoft directory (including United Arab Emirates in the fetched table).

**3. Koenig Solutions** — listed for South Africa, the United Kingdom, and the United Arab Emirates on https://learn.microsoft.com/en-us/credentials/support/partners . Homepage content and pricing were **not** fetched. Use the directory row as the evidence. Do not invent their prices.

**4. Warp Development** — https://www.warpdevelopment.com/offshore-software-development/  
South African company selling to international buyers. Title “Offshore Software Development - Warp Development”. Canonical and JSON-LD. Clutch profile https://clutch.co/profile/warp-development : 4.9 from 24 reviews, $25,000+ minimum, $50–$99/hour, 50–249 employees, Cape Town. This is the pattern KAYISE IT does not have: one offshore URL, one review platform, a stated minimum.

**5. HyperionDev with Stellenbosch University** — https://coding-bootcamps.sun.ac.za/immersive/ai-engineering and https://www.hyperiondev.com/  
AI and software bootcamp, online, certificate with a university partner, no prior experience required on the Stellenbosch page. HyperionDev’s own homepage fetch had no meta description, no canonical, and no JSON-LD. The university partnership is the trust signal, not the technical SEO.

**Clutch price context for international software buyers** (https://clutch.co/za/developers, 26 Oct 2026): CubeZoo 4.9 (31 reviews), $25–$49/hour, Johannesburg; SIVOXI 5.0 (15 reviews), $50–$99/hour, Sandton, ISO mentioned on the profile. KAYISE IT has no equivalent public rate card.

### 2.9 Keyword research

**Search volumes are UNVERIFIED.** No Keyword Planner, Ahrefs, or Search Console export was available. The table is intent and the live SERP evidence that these queries have commercial pages. Priority is based on fit with what KAYISE IT can already deliver (custom software, websites, practical Office and 4IR training, youth programmes), not on an invented volume number.

| Keyword theme | Intent | Evidence that a market exists | Fit for KAYISE IT now |
|---|---|---|---|
| website development South Africa / web design company Johannesburg | Buyer wants a site and a quote | Netgen, Webdo, One3 pages rank with portfolios and review counts. Webdo cites Google reviews: https://www.webdo.co.za/our-work/ | High. Landing exists but the title tag does not contain the phrase. |
| custom software development company Johannesburg / South Africa | Project buyer, high value | Netgen city page with from-prices. Clutch ZA list. | High for delivery. Low for rankings until a city page and proof exist. |
| Microsoft Office training Johannesburg / Pretoria / Durban / Cape Town | Course buyer or HR manager | Quest R1,990 Bedfordview; School of IT Johannesburg page with a price table; Spoclearn MOS Johannesburg at ZAR 17,539: https://www.spoclearn.com/za/course/microsoft-office-specialist-training/johannesburg/ | High if the offer is practical Office training. Low if the page implies an official Microsoft course code KAYISE IT cannot issue. |
| Microsoft official course / AZ-900 / AI-900 South Africa | Certification buyer | Torque IT course pages with exam-aligned titles and prices. Netcampus AI bootcamp names the exam codes. | Only after Training Services Partner enrolment and an MCT. Do not target exam-code keywords before that. |
| ICT training TVET college / 4IR skills training South Africa | College, SETA, youth programme buyer | KAYISE IT already has these URLs and MICT SETA / Ehlanzeni TVET named on the about page. Competing pages were not the ones in the Office SERP. | Highest near-term fit. Pages are too thin (about 230 words) and untitled. |
| drone building course South Africa / STEM school workshop | School buyer | KAYISE IT’s own landing is the clearest page found in this audit. Independent demand volume **UNVERIFIED**. | Good niche. Needs a syllabus, duration, and price band. |
| cyber security awareness training South Africa | HR / school safety | Landing exists. Enterprise SOC or pentest keywords would be the wrong fight. | Awareness training only, which is what the page actually says. |
| offshore software development South Africa / hire developers South Africa | UK, US, EU buyer | Warp offshore page; Netgen “outsourced software development South Africa”; Clutch ZA. | No page, no currency, no timezone line. Strong geographic fact: South Africa is UTC+2, which overlaps UK and EU mornings and US Eastern late morning. |
| remote Microsoft training UK / online Excel training for teams | L&D manager abroad | QA and New Horizons sell virtual instructor-led training with a phone number and a partner badge. | Sell live online Office and AI workshops in GBP/EUR/USD. Do not bid on “Microsoft Gold Learning Partner” terms. |
| AI training for youth South Africa / AI bootcamp | Parent, funder, graduate | Melsoft price and date; Netcampus 12-month bootcamp; HardCoded free youth platform https://hardcoded.co.za/ ; Stellenbosch/HyperionDev immersive. | Position as short practical programmes and employer projects, not a 12-month accredited bootcamp, unless that product exists. |
| IT company Nelspruit / Mbombela / computer support Mbombela | Local service | Contact title already includes Mbombela. Google Business Profile not verified. | Fastest local leads if the profile and NAP are fixed. Support and web work, not national enterprise “24/7”. |
| internship ICT Mpumalanga / learn programming South Africa | Job seeker, not a buyer | Site already ranks content for this in its own IA (`/internship`, `/opportunities`). | Keep, but do not let it be the homepage message. It attracts applicants, not clients. |

**Do not build doorway pages** that swap only the city name. Each city page needs one proof of delivery or an explicit “live online nationwide, on-site by arrangement” line, a local phone path, and different examples.

---

## 3. Phase 2 — Scoring matrix

Scores are 1–10 against the sales job (get found, be trusted, get a paid enquiry). “Best competitor” is the strongest *observed* rival for that row, not a lab score.

| Factor | Current state | Evidence / URL | Score | Best competitor (observed) | Gap | Sales impact | Effort | Priority |
|---|---|---|---|---|---|---|---|---|
| Technical SEO | Sitemap and robots.txt exist. HTTPS, www, and http all return 200. No canonical, no HSTS, no hreflang. Sitemap also returned 500 once. Private URLs are disallowed but not `noindex`. | https://kayiseit.com/robots.txt , https://kayiseit.com/sitemap.xml , `.htaccess` | 4 | Torque IT and Netgen: canonical on fetched pages | Split URLs and a flaky sitemap waste the small amount of authority the site has | H | L | P1 |
| On-page SEO | Most titles are “Kayise IT”. One description sitewide. Homepage has no H1. Several pages have two or more H1s. | Crawl 27 Oct 2026; `layouts/app.blade.php`; `home.blade.php` | 3 | Netgen city title includes service + city. QA title includes partner + country | The offer is invisible in search results | H | L | P1 |
| Content depth | Homepage ~677 words and five proof points. SEO landings ~230 words. One blog post, ID URL, placeholder author. Privacy policy is the deepest page. | Crawl word counts; `blogs.blade.php` | 4 | Torque IT course pages with outline, duration, price, dates. Melsoft syllabus modules | Thin pages will not beat a course outline or a scoped software page | H | M | P1 |
| Keyword targeting | Seven keyword-like URLs exist. Their title tags do not contain the keyword. No city or country pages. | Sitemap SEO paths; live titles | 3 | School of IT and Quest occupy “Microsoft Office Johannesburg”. Netgen owns a Johannesburg software URL | Right topics, wrong HTML, missing markets | H | M | P1 |
| Local SEO | Phone, street, and WhatsApp are on every page. City naming conflicts. No verified Google Business Profile. No Johannesburg, Pretoria, Durban, or Cape Town page. | Contact vs footer; search for the address | 3 | LGIT (Bryanston address on page) and Netgen (Randburg address, map, hours) | Mbombela buyers and Google Maps users cannot confirm the business in one click | H | L | P1 |
| International SEO | `lang` follows the app locale (effectively `en`). No hreflang, no USD/GBP/EUR, no country page, no timezone line. | Layout `lang` attribute; sitemap has no `/uk` or `/us` | 2 | Warp offshore landing; QA UK Microsoft page; Netgen outsourced-development page | International buyers have nothing to land on or to compare on price | H | M | P2 |
| Backlinks / authority | No verified referring-domain count. Not on the Clutch ZA list that was fetched. Partners named on the about page (MICT SETA, Ehlanzeni TVET, Tarsus, UMP CFERI) are unlinked brand mentions in the crawled text, not confirmed backlinks. | https://clutch.co/za/developers ; about page | 2 | Warp 24 Clutch reviews; CubeZoo 31. Authority metrics **UNVERIFIED** | Buyers and Google both lack third-party confirmation | H | H | P2 |
| Trust signals | Registration number, POPIA policy, named founder, five project outcomes, partner names. Microsoft partner badge not in the public directory. Blog byline is “Mary Jane Doe”. No review widget. | Privacy page; Microsoft directory; `blogs.blade.php` | 5 | LGIT lists Silver Learning Partner, SETA, B-BBEE on the homepage. Melsoft lists price and a date. | Proof exists and is then undermined by placeholders and an unverified partner story | H | M | P1 |
| Conversion | Contact form, phone, WhatsApp on the contact page and a chatbot WhatsApp control. Quote route requires auth. No public prices. No booking calendar found in public views. SEO landings link to contact. | `routes/web.php` `quote-form` middleware `auth`; contact page; crawl | 4 | Torque “Book now” plus price. Netgen price in the meta description. | The interested visitor is sent into account creation | H | M | P1 |
| Analytics / tracking | GA4 `G-HJTS8XQSPF` in the public layout and the admin layout. reCAPTCHA site key in the head. No GTM, Meta pixel, or LinkedIn Insight tag in the public layout. No call-click or WhatsApp-click event was found in the templates. | `layouts/app.blade.php` | 4 | **UNVERIFIED** for competitors (tags were not audited) | Leads cannot be tied to pages, so the next 90 days cannot be judged | M | L | P1 |
| Social proof | Case-study outcomes and partner logos on the homepage. Social profiles are linked. No Google rating embed. Placeholder author on the blog. | Homepage crawl; footer links | 4 | Webdo publishes Google review excerpts. SIVOXI and Warp show Clutch scores. | Logos without a review do less work than one verified client quote | M | M | P2 |
| Lead nurturing | `subscribe` route exists in `routes/web.php`. No newsletter block was found in the public layout or footer search. No retargeting pixel. | `routes/web.php`; layout grep | 2 | **UNVERIFIED** for competitor email programmes | A college or UK buyer who is not ready today is lost | M | M | P3 |

---

## 4. Phase 3 — Opportunity matrix

Impact means expected effect on paid enquiries in the next two quarters. Effort means time for a small team (founder, one developer, one person who writes and follows up).

### Quick wins (high impact, low effort)

1. Pass `title` and `description` into `<x-app-layout>` on every public view, and delete the unused `@section('meta')` blocks.
2. Write a unique title and description for every URL already in the sitemap, within 60 and 155 characters.
3. Add one H1 on the homepage that states software, websites, and training.
4. 301 `http` and `www` to `https://kayiseit.com`, then add a canonical tag on every page.
5. `noindex` on login, register, password, dashboard, student, profile, checkout, staff register, certification download, email preview, and Harambean.
6. Remove “Mary Jane Doe” and use the real author and `created_at`.
7. One NAP line in the footer, contact page, privacy policy, and about page.
8. Alt text on the staff photo and a real alt on the gallery lightbox.
9. Google Business Profile for the Mbombela office, with the same NAP, hours, and photos from `/gallery`.
10. Mark GA4 events for form submit, WhatsApp click, and `tel:` click.
11. Take the quote form out from behind `auth`, or put a short public brief form on `/contact`.

### Big bets (high impact, high effort)

1. Microsoft Training Services Partner enrolment, MCT on the team, and only then exam-aligned course pages. Requirements are public: official courseware, MCT delivery, achievement codes, Metrics that Matter survey — https://learn.microsoft.com/en-us/partner-center/membership/mpn-benefits-map-competency-learning-option-enroll
2. Five sales-grade service pages (software, web, Office training, 4IR/AI youth, TVET ICT) at 800+ words with syllabus or scope, proof, and a price band.
3. City pages for Johannesburg, Pretoria, Durban, and Cape Town, plus Mbombela, each with a real delivery statement.
4. International offer: offshore software and remote training, quoted in USD, GBP, and EUR, with a timezone line.
5. Clutch and GoodFirms profiles fed by the five existing case studies, and a review ask to those clients.
6. Twelve-month content plan in section 5.3, written as landing pages first and blog posts second.

### Fill-ins (lower impact or later)

1. hreflang only after `/uk` and `/us` exist. Do not emit hreflang to pages that are not built.
2. Course and Service JSON-LD once prices and durations are real.
3. Blog URLs changed from `/blogs/displayblog/1` to slugs, with 301s.
4. WebP versions of the team and banner JPEGs; stop linking CSS twice.
5. Newsletter: one email after a quote request, one after a training enquiry. Retargeting only after the quote event exists.
6. Upwork or a similar marketplace for one small international project, to collect a public review. Not the main channel.
7. Career-mapping pages kept for youth programmes, with descriptions that do not compete with the service pages.

### Avoid

1. A Microsoft partner logo until the name is on the Microsoft directory or Partner Center shows the designation.
2. City pages that only swap the city name and invent an office.
3. Buying backlinks or bulk directory submissions.
4. Publishing review counts that are not on Google or Clutch.
5. Targeting Azure architect or “Microsoft Gold” keywords before the company can deliver those courses.
6. Letting internship and “Mary Jane Doe” blog content be the pages Google associates with the brand.
7. A second site on `kayiseit.co.za` that copies this one. Use that domain only as a redirect to `https://kayiseit.com` if it is owned. Whether it currently redirects was **not** tested.

---

## 5. Phase 4 — Action plan

### 5.1 30 / 60 / 90 days

Owners are roles. The about page names Thando Hlophe as Founder. The site does not name a marketing hire. “Comms” means whoever posts to LinkedIn and answers info@.

Baselines for traffic, rankings, and conversion rate are **UNVERIFIED** until someone opens GA4 property `G-HJTS8XQSPF` and Search Console. Do not set a percentage target against an unknown number. The KPIs below are counts.

#### Days 1–30 — make the current site quotable

| Work | Owner | KPI at day 30 |
|---|---|---|
| Apply the Phase 5 meta, canonical, noindex, and H1 fixes after approval | Developer | 0 public URLs in a recrawl with title “Kayise IT” except where that is the full intended title. 0 URLs with the default description. |
| HTTPS + host 301 | Developer | `http://` and `www` return 301 to `https://kayiseit.com` |
| Public quote form, NAP cleanup, delete placeholder author | Developer + Founder | Test enquiry received at info@kayiseit.co.za. Footer, contact, and privacy show the same address. |
| Google Business Profile | Founder | Profile live, NAP matches the site, 5 photos from the gallery |
| GA4 events: `generate_lead`, `whatsapp_click`, `phone_click` | Developer | Events visible in GA4 DebugView |
| Search Console | Founder or developer | Property verified, sitemap submitted, coverage checked for the host duplicates |
| Ask My Gig Guide, NDS Academy, Child Welfare, and the Unisa/NYDA contact for one sentence each | Founder | At least 2 replies |

#### Days 31–60 — pages that can rank and close

| Work | Owner | KPI at day 60 |
|---|---|---|
| Rebuild the seven SEO landings to the outlines in 5.2, with price bands the founder approves | Comms + Founder | Each page 800+ words, one H1, internal links to a case study and to contact |
| Mbombela page plus one Gauteng page (Johannesburg) if on-site delivery is real | Comms | Both indexed. Enquiry form records the city. |
| Case-study titles fixed and linked from the matching service page | Developer | 5 case-study titles unique and under 60 characters |
| Clutch profile using those case studies | Founder | Profile public, even with 0 reviews |
| Microsoft decision: start Training Services Partner onboarding **or** rewrite Office pages so they cannot be read as official exam courses | Founder | Written decision in the site copy |

**Lead KPI:** 15 tracked enquiries in days 31–60, tagged software / web / training / other.  
**Ranking KPI:** record positions for the 12 keywords in 5.3. Expect few page-1 rankings this early. The point is a baseline.  
**International KPI:** 0 is acceptable. The pages are not up yet.

#### Days 61–90 — international and proof

| Work | Owner | KPI at day 90 |
|---|---|---|
| `/international/offshore-software-development`, `/international/remote-training`, `/uk`, `/us` | Comms + Developer | 4 indexed URLs, prices shown in USD and GBP (EUR on the training page) |
| Pretoria, Durban, Cape Town pages only if the Johannesburg page produced a real process for out-of-town delivery | Comms | Pages live or explicitly deferred |
| Three client reviews requested on Google and one on Clutch | Founder | 3 Google reviews or a documented “asked, waiting” list |
| First four articles in 5.3 | Comms | Published, each linked from one service page |
| Weekly pipeline review | Founder | Conversion rate = tracked enquiries that received a written quote, divided by tracked enquiries. Target: a quote sent within 1 business day for every complete brief. |

**Day-90 outcome targets (not vanity traffic):**

- Tracked enquiries in the 90 days: 40 or more, once tracking has been on for the full period. If tracking starts late, count only the days it was on and say so.
- International enquiries: 5 or more from the new pages, LinkedIn, or Clutch. If zero, the offer or the price band is wrong, not the blog calendar.
- Rankings: report the 12 keywords. A useful early sign is impressions in Search Console for the service URLs, not position 1.
- Conversion rate: share of enquiries that become a sent quote. A paid-win rate needs the founder’s invoice list and is outside the website.

### 5.2 Proposed site structure

Keep one canonical service URL. Redirect the `/small` duplicate when a dedicated page exists. Do not create a page per city per service (that is a doorway grid). Create one page per service and one page per market.

| URL | Title (chars) | Meta description (chars) | H1 |
|---|---|---|---|
| https://kayiseit.com/ | Software, Web and IT Training \| KAYISE IT (42) | Custom software, websites, and practical IT training from Mbombela for South African and remote teams. Ask for a written quote. (131) | Software, websites, and practical IT training |
| https://kayiseit.com/services/custom-software-development | Custom Software Development South Africa \| KAYISE IT (52) | Custom business software, APIs and integrations for South African organisations. Book a scoping call and get a written quote. (125) | Custom software development in South Africa |
| https://kayiseit.com/services/website-development-south-africa (exists) | Web Development South Africa \| KAYISE IT (40) | Mobile-friendly websites for schools, colleges and businesses in South Africa. Clear pages, fast load, enquiry-ready. (117) | Website development for South African organisations |
| https://kayiseit.com/services/microsoft-office-productivity-training (exists) | Microsoft Office Training South Africa \| KAYISE IT (50) | Practical Word, Excel, PowerPoint and Outlook training for staff and learners. Classroom, on-site or live online. (113) | Microsoft Office training for teams and learners |
| https://kayiseit.com/services/ai-and-4ir-skills-training | AI and 4IR Skills Training \| KAYISE IT (38) | Hands-on AI and 4IR training for youth, TVET colleges and teams. Projects, assessments and certificates of completion. (118) | Practical AI and 4IR skills training |
| https://kayiseit.com/services/ict-training-for-tvet-colleges (exists) | ICT Training for TVET Colleges \| KAYISE IT (42) | Lab-based ICT and digital literacy for TVET learners, with assessments and employability-focused delivery. (106) | ICT training for TVET colleges |
| https://kayiseit.com/services/drone-building-course-south-africa (exists) | Drone Building Course South Africa \| KAYISE IT (46) | Hands-on drone building for schools and youth programmes. Assembly, testing and STEM sessions, on-site or scheduled. (115) | Drone building course in South Africa |
| https://kayiseit.com/services/cyber-security-awareness-training | Cyber Security Awareness Training \| KAYISE IT (45) | Phishing, passwords and data-protection habits for staff and learners. Practical sessions, not a penetration-test product. (120) | Cyber security awareness training |
| https://kayiseit.com/services/it-consulting-south-africa (exists) | IT Consulting South Africa \| KAYISE IT (36) | Technology planning for schools, colleges and businesses. Help choosing systems, then support through rollout. (110) | IT consulting for South African organisations |
| https://kayiseit.com/locations/mbombela | IT Company in Mbombela \| KAYISE IT (34) | Software, websites and skills training from our Mbombela office at 39B Brown Street. Call or WhatsApp to book. (110) | IT services in Mbombela |
| https://kayiseit.com/locations/johannesburg | IT Services in Johannesburg \| KAYISE IT (39) | Software, websites and staff training for Johannesburg organisations. Remote delivery from Mbombela, on-site by arrangement. (124) | IT services for Johannesburg |
| https://kayiseit.com/locations/pretoria | IT Services in Pretoria \| KAYISE IT (35) | Software, websites and Microsoft skills training for Pretoria and Tshwane teams. Live online or on-site by arrangement. (119) | IT services for Pretoria |
| https://kayiseit.com/locations/durban | IT Services in Durban \| KAYISE IT (33) | Websites, custom software and practical IT training for Durban businesses. English delivery, SAST business hours. (113) | IT services for Durban |
| https://kayiseit.com/locations/cape-town | IT Services in Cape Town \| KAYISE IT (36) | Custom software and team training for Cape Town companies. Overlap with UK hours. Written scope before you commit. (114) | IT services for Cape Town |
| https://kayiseit.com/international/offshore-software-development | Offshore Software Development \| KAYISE IT (41) | South African developers for UK, US and EU teams. English, SAST hours, written scope, you keep the code. (104) | Offshore software development from South Africa |
| https://kayiseit.com/international/remote-training | Remote Microsoft Training \| KAYISE IT (37) | Live online Microsoft Office and practical AI training for teams outside South Africa. Quoted in USD, GBP or EUR. (113) | Remote training for international teams |
| https://kayiseit.com/uk | Software Development for UK Teams \| KAYISE IT (45) | Custom software from a South African team online during UK hours. Fixed scope, weekly demos, USD or GBP quotes. (111) | Software development for UK teams |
| https://kayiseit.com/us | Software Development for US Teams \| KAYISE IT (45) | Remote software delivery from South Africa for US companies. Overlap with US Eastern morning. Quotes in USD. (108) | Software development for US teams |

Character counts were checked on 27 Oct 2026. All titles are under 60 characters. All descriptions are under 155.

Redirect plan:

- `/services/web-development/small` → `/services/website-development-south-africa`
- `/services/software-development/small` → `/services/custom-software-development`
- `/services/4ir-skills-training/small` → `/services/ai-and-4ir-skills-training`
- `/services/it-consulting/small` → `/services/it-consulting-south-africa`
- `/services/4ir-skills-training` → `/services/ai-and-4ir-skills-training` after the new page exists
- Keep `/services/cyber-security-training-south-africa` as a 301 to the awareness URL so the old path is not a second thin page

`/services/tech-support/small`, cloud, backup, and networking should stay only if those services are sold. If they are not, `noindex` them and remove them from the sitemap. The services page currently lists them. Confirm with the founder before hiding them.

### 5.3 Content plan — 12 pieces

Write these as landing pages if a buyer could enquire from them. Use the blog only for the two marked as articles. One author, real name, no “Mary Jane Doe”.

| # | URL suggestion | Target keyword | Intent | What the page must contain |
|---|---|---|---|---|
| 1 | `/services/website-development-south-africa` | website development South Africa | Commercial | Scope options, what is not included, My Gig Guide result, price band, 3-step quote |
| 2 | `/services/custom-software-development` | custom software development South Africa | Commercial | Who it is for, stack actually used (the homepage lists HTML, CSS, JavaScript, PHP, Laravel, Tailwind), NDS Academy result, price band |
| 3 | `/services/microsoft-office-productivity-training` | Microsoft Office training South Africa | Commercial | Modules, duration, class size, certificate of attendance vs official Microsoft exam (be explicit), price per day |
| 4 | `/locations/johannesburg` | IT training Johannesburg | Commercial, local | How Gauteng delivery works, which courses can be on-site, link to Office and AI pages |
| 5 | `/services/ict-training-for-tvet-colleges` | ICT training for TVET colleges | Commercial, institutional | Outcomes, a sample week, assessment, Ehlanzeni or another real college reference if permitted |
| 6 | `/services/ai-and-4ir-skills-training` | 4IR skills training South Africa | Commercial | What is taught in week 1, tools used, youth vs corporate variants, Unisa/NYDA outcome if permitted |
| 7 | `/international/offshore-software-development` | offshore software development South Africa | Commercial, international | Timezone overlap, English, IP ownership, sample weekly rhythm, USD/GBP band |
| 8 | `/uk` | software development company for UK | Commercial, international | Same offer as 7, priced in GBP, one sentence on SAST = UK+1 in summer / UK+2 in winter. Verify the clock when publishing. |
| 9 | `/blogs/how-to-choose-a-software-company-south-africa` | how to choose a software development company South Africa | Commercial investigation | Article. A checklist. Link to the software page. Do not copy Netgen’s checklist. |
| 10 | `/blogs/microsoft-office-training-vs-microsoft-certification` | Microsoft Office certification South Africa | Commercial investigation | Article. Explain attendance certificate vs MOS/role-based exams so buyers are not misled. |
| 11 | `/services/drone-building-course-south-africa` | drone building course South Africa | Commercial, education | Age group, duration, equipment, safety, price per school |
| 12 | `/locations/mbombela` | IT company Nelspruit / Mbombela | Local commercial | Map, hours, parking or building instructions, services a walk-in or local call can buy |

### 5.4 International strategy

**Positioning that the site can defend today:** a Mbombela team that builds websites and business software, and trains people in practical digital skills, working in English on South African time. South Africa is UTC+2. That overlaps the UK and much of Europe for a shared morning, and the US East Coast later in the South African day. Cost versus London or New York is a fair sales point only with a real quote. This audit did not verify KAYISE IT’s rates, so no “40% cheaper” claim is included.

**Do not position as** “Microsoft-certified training partner” until the directory or Partner Center says so. The defendable training line for foreign buyers is live online Office productivity and practical AI workshops, with a named facilitator and a certificate of completion.

**Countries, in the order to chase them:**

| Rank | Market | Why this order | First offer |
|---|---|---|---|
| 1 | United Kingdom | Timezone overlap, English, QA owns official Microsoft training so do not fight them there. Win custom software and practical workshops. | `/uk` plus GBP quotes |
| 2 | United States (East Coast first) | Largest software-buyer market on Clutch. Overlap is shorter, so say which hours you will be online. | `/us` plus USD quotes |
| 3 | Netherlands, Germany, Nordics | English is normal in software buying. EUR quotes. EU data questions will come; the privacy page is POPIA, so add one paragraph on cross-border processing before pitching EU personal data. | Remote training page, EUR |
| 4 | Rest of Africa (Botswana, Namibia, Kenya, Nigeria, Ghana) | Similar training-buyer problem, travel is more plausible than to the US. **No demand figures were verified.** | Online cohorts, ZAR or USD |
| 5 | United Arab Emirates and wider Middle East | Microsoft directory shows a crowded training market (New Horizons, Koenig, Global Knowledge, and others). Software outsourcing is the opening, training is not, until a partner badge exists. | Offshore software page, USD |
| 6 | Gauteng, then Durban and Cape Town | These are domestic, and they will produce revenue sooner than the Middle East. They sit in the international plan because the same pages and proof feed both. | City pages |

**Pricing display:** a band, not a fake precision. Example structure the founder must fill with real numbers before publish:

- Website: from ZAR ____ / USD ____ / GBP ____
- Custom software discovery: fixed fee in ZAR, USD, or GBP
- Training: per learner per day, or per class, in the buyer’s currency
- Say “excluding VAT” for South Africa. Do not invent tax treatment for the UK or US. “Quote excludes local taxes” is enough until an accountant confirms.

**Platforms:**

| Platform | Use | URL |
|---|---|---|
| Clutch | Primary international shortlist. Profile, then reviews. | https://clutch.co/ |
| GoodFirms | Second profile after Clutch is complete. | https://www.goodfirms.co/ |
| LinkedIn | Founder posts the case studies and the UK page. Company page already exists. | https://www.linkedin.com/company/kayise-it/ |
| Microsoft Marketplace partner directory | Only after Training Services or Solutions Partner status. Instructions: https://learn.microsoft.com/en-us/partner-center/customers/create-a-marketing-profile | — |
| Upwork | Optional, one small fixed project to learn the buyer’s questions. Do not make it the brand. | https://www.upwork.com/ |
| Google Business Profile | Local and “near me”, not international. | — |

### 5.5 Conversion fixes

1. **One primary action** on service pages: “Request a written quote”. Secondary: WhatsApp with a prefilled message that includes the page name (`?text=`). Phone as text, not only an image.
2. **Remove login from the quote path.** Account creation before a price conversation cuts commercial leads. Keep accounts for students and the certificate download.
3. **Price bands** on software, web, and training. Torque IT and Netgen both show numbers and still take custom work.
4. **Three fields before the long form:** name, email or WhatsApp, what you need. Ask for budget and deadline on step two.
5. **Reply standard:** one business day, written in the thank-you state. Measure it.
6. **Proof next to the button:** one number from a real project, with the client name only if they agree. The homepage already uses My Gig Guide, NDS Academy, Child Welfare Nelspruit, and Unisa Enterprise & NYDA.
7. **Stop the mixed promise** of “24/7 support” and “enterprise-grade” on pages that also sell school workshops, unless a support contract exists. Buyers notice. The services page currently says both.
8. **Thank-you URL** `/contact/thank-you` that is `noindex` and fires the GA4 lead event. Today success appears to be a session flash on `/contact`, which is easy to miss in analytics.
9. **WhatsApp** is already in the layout (`kayise-chatbot-whatsapp`) and on the contact page (+27 69 390 7862). Track the click. Do not add a second widget.
10. **Booking:** a calendar link is useful for training dates. Add it only if someone will accept the bookings. An empty calendar is worse than a phone number.

---

## 6. Phase 5 — Proposed code changes (not applied)

Approval is required before any of this is edited on the site. Diffs are against the workspace as of 27 October 2026.

### 6.1 Why the meta tags fail

`@section('meta')` in the child is never yielded. Fix the layout once, then pass `title` and `description` on each `<x-app-layout>`. Also clear compiled views after deploy (`php artisan view:clear`), because the contact page’s on-disk description was not what the live HTML showed.

### 6.2 `resources/views/layouts/app.blade.php`

Add after the viewport meta. Do not invent `hreflang` alternates until `/uk` and `/us` exist. `en` is the only live language.

```blade
<link rel="canonical" href="{{ url()->current() }}">
<meta name="robots" content="{{ !empty($metaNoindex) ? 'noindex, nofollow' : 'index, follow' }}">
<meta property="og:title" content="{{ $metaTitle ?? config('app.name', 'KAYISE IT') }}">
<meta property="og:description" content="{{ $metaDescription ?? 'Custom software, websites, and practical IT training from Mbombela, South Africa.' }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_ZA">
@if(!empty($metaOgImage))
    <meta property="og:image" content="{{ $metaOgImage }}">
@endif
```

Replace the default description string with the shorter one above so untitled pages are at least accurate.

Add before `</body>` only on public pages (not `dashboard/*`):

```blade
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => ['Organization', 'LocalBusiness'],
    '@id' => 'https://kayiseit.com/#organization',
    'name' => 'KAYISE IT',
    'url' => 'https://kayiseit.com/',
    'email' => 'info@kayiseit.co.za',
    'telephone' => '+27693907862',
    'foundingDate' => '2015',
    'identifier' => '2015/184122/07',
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Suite 2, 2nd Floor, Nelbro Building, 39B Brown Street',
        'addressLocality' => 'Mbombela',
        'addressRegion' => 'Mpumalanga',
        'postalCode' => '1201',
        'addressCountry' => 'ZA',
    ],
    'areaServed' => ['ZA', 'GB', 'US'],
    'sameAs' => [
        'https://www.linkedin.com/company/kayise-it/',
        'https://www.facebook.com/KAYISEIT',
        'https://instagram.com/kayiseit',
        'https://x.com/kayise_it',
        'https://www.youtube.com/channel/UCrAixDqFR92LBqC7OBF3Eqw',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
```

Use the street line the founder confirms. The block above uses the contact-page wording, not the footer’s “Office 2”.

`Course` and `Service` schema should be added per page only when `offers.price` is a real number. Empty offers are worse than no schema. Example for the Office page once a price exists:

```json
{
  "@context": "https://schema.org",
  "@type": "Course",
  "name": "Microsoft Office productivity training",
  "description": "Practical Word, Excel, PowerPoint and Outlook training.",
  "provider": { "@id": "https://kayiseit.com/#organization" },
  "inLanguage": "en",
  "offers": {
    "@type": "Offer",
    "priceCurrency": "ZAR",
    "price": "REPLACE_WITH_REAL_PRICE",
    "availability": "https://schema.org/InStock",
    "url": "https://kayiseit.com/services/microsoft-office-productivity-training"
  }
}
```

Do not publish that block until `REPLACE_WITH_REAL_PRICE` is gone.

`Service` schema on the software page:

```json
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "Custom software development",
  "serviceType": "Software development",
  "provider": { "@id": "https://kayiseit.com/#organization" },
  "areaServed": "ZA",
  "url": "https://kayiseit.com/services/custom-software-development"
}
```

### 6.3 `resources/views/layouts/guest.blade.php`

Login and register use this layout. Add:

```blade
<meta name="robots" content="noindex, nofollow">
<title>Sign in | KAYISE IT</title>
```

Remove the duplicate `<title>` that prints `config('app.name')`.

### 6.4 `.htaccess`

Inside `RewriteEngine On`, before the front-controller rule:

```apache
RewriteCond %{HTTPS} !=on
RewriteRule ^ https://kayiseit.com%{REQUEST_URI} [L,R=301]

RewriteCond %{HTTP_HOST} ^www\.kayiseit.com$ [NC]
RewriteRule ^ https://kayiseit.com%{REQUEST_URI} [L,R=301]
```

Test `/login` and POST forms after this. A redirect loop means the host terminates SSL upstream and `%{HTTPS}` is never `on`. In that case use the host’s real forwarded-proto header instead of shipping a loop. This was not tested, because the rules were not applied.

### 6.5 Homepage H1

In `resources/views/home.blade.php`, the first visible heading is an H2 (“Software, web, and IT support from Nelspruit”). Change that element to `h1` and pass:

```blade
<x-app-layout
    title="Software, Web and IT Training | KAYISE IT"
    description="Custom software, websites, and practical IT training from Mbombela for South African and remote teams. Ask for a written quote."
>
```

Delete the `@section('meta')` block.

Apply the same attribute pattern to about, services, training-skills, announcements, privacy, terms, the SEO landing template, and both case-study views. For case studies, change the opening tag to:

```blade
<x-app-layout
    :title="$metaTitle ?? null"
    :description="$metaDescription ?? null"
>
```

That works only if the controller’s `->with([...])` is in scope inside the component. If it is not, pass the strings from the controller into `compact()` and bind those variables. Verify with a curl of the title after deploy. The case-study bug is that the view ignores the controller today.

### 6.6 Sitemap and robots

`app/Http/Controllers/SitemapController.php`:

- Remove `harambean` until the noindex tag is confirmed live, or keep it out permanently if the page stays a private application video.
- Do not list both a keyword landing and the matching `/small` URL. List the landing only.
- Add `locations/*` and `international/*` when those routes exist.
- Skip `/toolkit` while the H2 still says the workbook is coming soon.

`robots.txt` already disallows the private paths. Add `Disallow: /usina` only if that registration page should stay out of search. It is a public form today, so leave it allowed and give it a real title, or `noindex` it if it is a one-off programme.

### 6.7 Alt text

`about` staff image: `alt="Thando Hlophe, Founder of KAYISE IT"` if that file is his photo. The URL is `Staff/thando_hlophe/profile.jpg`.

Gallery lightbox: bind the image’s stored caption, not the JavaScript expression currently sitting in the alt attribute.

Blog card: use the post title as alt, not “Blog Image”.

### 6.8 Blog byline

`resources/views/blogs.blade.php` line 28 is hardcoded:

```blade
<h1 class="text font-semibold text-gray-800 dark:text-white mt-2">Author: Mary Jane Doe/ Created at: 27 August 2023</h1>
```

Replace with a paragraph, not an H1:

```blade
<p class="mt-2 text-gray-700">{{ $blogs->first()->author_name ?? 'KAYISE IT' }} · {{ optional($blogs->first()->created_at)->format('j F Y') }}</p>
```

Only if `author_name` exists on the model. If it does not, print `KAYISE IT` and the real `created_at`, and add an author field later. The same hardcoded string is in `resources/views/admin/blogs/viewblog.blade.php`.

### 6.9 What not to change in the same pass

- Do not add hreflang.
- Do not add Course schema with a guessed price.
- Do not noindex the service landings.
- Do not commit `.env`.

---

## 7. Source list

- https://kayiseit.com/ and the URLs in section 2.4, fetched 27 October 2026
- https://kayiseit.com/robots.txt
- https://kayiseit.com/sitemap.xml
- https://kayiseit.com/privacy (registration number, Information Officer, address)
- https://learn.microsoft.com/en-us/credentials/support/partners
- https://learn.microsoft.com/en-us/partner-center/membership/mpn-benefits-map-competency-learning-option-enroll
- https://learn.microsoft.com/en-us/partner-center/customers/create-a-marketing-profile
- https://torque-it.com/
- https://torque-it.com/product/microsoft-power-platform-fundamentals/
- https://www.netcampus.com/tech/microsoft
- https://netcampus.com/bootcamps/view/ai-engineering
- https://www.lgitsmart.com/
- https://www.netgen.co.za/software-development-company-johannesburg/
- https://www.netgen.co.za/outsourced-software-development-south-africa/
- https://www.melsoftacademy.com/programme/ai-software-engineering
- https://www.questcomputerskills.co.za/product-page/ms-office
- https://www.schoolofit.co.za/microsoft-office-courses-johannesburg/
- https://www.spoclearn.com/za/course/microsoft-office-specialist-training/johannesburg/
- https://lifetrainingcentre.com/microsoft-office-suite-course/
- https://www.qa.com/browse/partners/microsoft/
- https://www.newhorizons.com/find-training/microsoft-technical-training
- https://newhorizons.co.za/
- https://www.warpdevelopment.com/offshore-software-development/
- https://www.warpdevelopment.com/about-us/
- https://clutch.co/za/developers
- https://clutch.co/profile/warp-development
- https://clutch.co/profile/sivoxi
- https://coding-bootcamps.sun.ac.za/immersive/ai-engineering
- https://www.hyperiondev.com/
- https://hardcoded.co.za/
- https://www.linkedin.com/company/kayise-it/
- https://linkedin.com/in/thando-hlophe-5846928b
- https://www.facebook.com/KAYISEIT
- https://x.com/kayise_it
- https://www.youtube.com/channel/UCrAixDqFR92LBqC7OBF3Eqw
- https://rentechdigital.com/smartscraper/business-report-details/south-africa/list-of-computer-consultants-in-mpumalanga
- Workspace: `resources/views/layouts/app.blade.php`, `resources/views/layouts/guest.blade.php`, `app/Http/Controllers/SitemapController.php`, `app/View/Components/AppLayout.php`, `routes/web.php`, `.htaccess`, `resources/views/blogs.blade.php`

---

## 8. Items marked UNVERIFIED

- Google result counts and a complete index inventory (`site:` did not return a reliable list)
- Whether `/login` is currently indexed
- PageSpeed Insights / Core Web Vitals scores (API HTTP 429)
- Keyword search volumes
- Backlink counts and domain authority
- Google Business Profile existence and rating
- LinkedIn follower count, Instagram activity, YouTube subscriber count, Crunchbase profile
- A Poland office mentioned only in a third-party company extract
- RentechDigital “1 review, score 4” as a real customer rating
- KAYISE IT’s internal Microsoft partner paperwork, if any
- Koenig Solutions page content and pricing
- Competitor email nurture and ad pixels
- GA4 traffic, enquiry, and conversion baselines
- Whether `kayiseit.co.za` redirects to `kayiseit.com`
