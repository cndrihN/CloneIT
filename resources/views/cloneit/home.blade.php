@extends('cloneit.layout')
@section('content')
<section class="cv-hero" id="top">
  <div class="cv-book-scene" data-cv-book-carousel>
    <div class="cv-book-stage" role="region" aria-label="Project book collection. Swipe or drag left and right to rotate through the books." tabindex="0">
      <button class="cv-book cv-book--anerp" type="button" data-book-index="0" aria-label="ANERP — author and developer CNdrih">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / PROJECT SERIES</span><b>01</b></span>
            <span class="cv-book-art cv-book-art--anerp" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="cv-book-title">ANERP</span>
            <span class="cv-book-subtitle">ENTERPRISE RESOURCE PLANNING</span>
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
            <span class="cv-book-imprint">SYSTEMS · OPERATIONS · FINANCE</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>ANERP</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>

      <button class="cv-book cv-book--oreshnik" type="button" data-book-index="1" aria-label="Oreshnik — author and developer CNdrih">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / PROJECT SERIES</span><b>02</b></span>
            <span class="cv-book-art cv-book-art--oreshnik" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="cv-book-title">Oreshnik</span>
            <span class="cv-book-subtitle">AI AGENTS &amp; ANDROID</span>
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
            <span class="cv-book-imprint">TOOLS · AUTOMATION · INTELLIGENCE</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>Oreshnik</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>

      <button class="cv-book cv-book--cloneit" type="button" data-book-index="2" aria-label="CloneIT — author and developer CNdrih">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / PROJECT SERIES</span><b>03</b></span>
            <span class="cv-book-art cv-book-art--cloneit" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="cv-book-title">CloneIT</span>
            <span class="cv-book-subtitle">DESIGN &amp; DIGITAL CRAFT</span>
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
            <span class="cv-book-imprint">IDEAS · INTERFACES · ENGINEERING</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>CloneIT</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>

      <button class="cv-book cv-book--dolleve" type="button" data-book-index="3" aria-label="Dolleve — author and developer CNdrih">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / PROJECT SERIES</span><b>04</b></span>
            <span class="cv-book-art cv-book-art--dolleve" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="cv-book-title">Dolleve</span>
            <span class="cv-book-subtitle">REWARDS &amp; COMMUNITY</span>
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
            <span class="cv-book-imprint">MOBILE · REWARDS · CONNECTION</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>Dolleve</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>

      <button class="cv-book cv-book--bira" type="button" data-book-index="4" aria-label="Bira Consultants — author and developer CNdrih">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / PROJECT SERIES</span><b>05</b></span>
            <span class="cv-book-art cv-book-art--bira" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="cv-book-title">Bira</span>
            <span class="cv-book-subtitle">TALENT &amp; RECRUITMENT</span>
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
            <span class="cv-book-imprint">PEOPLE · OPPORTUNITY · GROWTH</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>Bira</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
    </div>
    <div class="cv-book-caption" aria-hidden="true"><span>PROJECT BOOKS</span><span class="cv-book-count" data-book-count>01 / 05</span><b>SWIPE OR DRAG TO ROTATE</b></div>
    <span class="cv-book-live" data-book-live aria-live="polite" aria-atomic="true"></span>
  </div>
  <div class="container cv-hero-grid">
    <div class="cv-hero-copy">
      <div class="eyebrow"><span class="eyebrow-line"></span>IT INFRASTRUCTURE & SOFTWARE DEVELOPMENT</div>
      <h1>Casper<br><em>N’<span>drih.</span></em></h1>
      <p class="cv-role">Full-Stack Developer <i>·</i> IT Infrastructure</p>
      <p class="cv-intro">I build practical web and mobile software, and help keep the systems behind it running reliably. Self-taught, hands-on, and always learning.</p>
    </div>
    <div class="cv-hero-visual"><div class="cv-portrait-orbit orbit-one"></div><div class="cv-portrait-orbit orbit-two"></div><div class="cv-monogram">C<span>.</span></div><div class="cv-availability"><i></i><span><b>Open to opportunities</b><small>Software · infrastructure · support</small></span></div><div class="cv-location">PAPUA NEW GUINEA <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></div><div class="cv-stat-card"><span>8+</span><small>YEARS BUILDING<br>SOFTWARE</small></div></div>
  </div>
</section>
<section class="cv-skill-strip"><div class="container"><span class="cv-strip-label">WORKING ACROSS</span><div class="cv-skill-marquee"><span>Web applications</span><i class="ri-sparkling-line cv-skill-separator" aria-hidden="true"></i><span>Mobile development</span><i class="ri-sparkling-line cv-skill-separator" aria-hidden="true"></i><span>IT support</span><i class="ri-sparkling-line cv-skill-separator" aria-hidden="true"></i><span>Network administration</span><i class="ri-sparkling-line cv-skill-separator" aria-hidden="true"></i><span>Web applications</span></div></div></section>
<section class="section cv-about-section" id="about"><div class="container cv-about-grid"><div class="section-eyebrow"><span>01</span> — A LITTLE ABOUT ME</div><div><h2>Self-taught.<br><em>Built by doing.</em></h2><p class="section-lede">I’m a highly motivated full-stack developer who enjoys designing and building scalable, user-friendly web applications and Android apps. My path into technology wasn’t through a computer science degree; I learned through hands-on practice, problem-solving, and making use of online resources.</p><p class="cv-about-more">Over the years, I’ve worked across frontend, backend, and Android development, alongside IT support and network administration. I adapt quickly, care about the details, and like turning complicated problems into useful, dependable experiences.</p><div class="cv-about-note"><span>MY APPROACH</span><b>Stay curious. Solve the real problem. Keep making it better.</b></div></div></div></section>
<section class="section cv-skills-section" id="skills"><div class="container"><div class="section-heading"><div class="section-eyebrow"><span>02</span> — TOOLS I WORK WITH</div><h2>A broad toolkit,<br><em>practical by nature.</em></h2></div><div class="cv-skill-groups"><article class="cv-skill-group"><span class="cv-skill-icon"><span class="material-symbols-outlined" aria-hidden="true">code</span></span><div><h3>Languages &amp; backend</h3><div class="cv-chips"><span>JavaScript</span><span>PHP</span><span>Python</span><span>SQL</span><span>Java</span><span>Kotlin</span><span>C++</span><span>Node.js</span><span>ExpressJS</span><span>Laravel</span></div></div></article><article class="cv-skill-group"><span class="cv-skill-icon"><span class="material-symbols-outlined" aria-hidden="true">devices</span></span><div><h3>Web &amp; mobile</h3><div class="cv-chips"><span>React</span><span>React Native</span><span>Objective-C</span><span>Swift</span><span>Web development</span><span>Mobile development</span></div></div></article><article class="cv-skill-group"><span class="cv-skill-icon"><span class="material-symbols-outlined" aria-hidden="true">lan</span></span><div><h3>Infrastructure &amp; support</h3><div class="cv-chips"><span>IT support</span><span>Network administration</span><span>Troubleshooting</span><span>Systems support</span></div></div></article></div></div></section>
<section class="section cv-experience-section" id="experience"><div class="container"><div class="cv-section-top"><div><div class="section-eyebrow"><span>03</span> — WHERE I’VE WORKED</div><h2>Experience that<br><em>keeps me learning.</em></h2></div><p>Software, people, and the systems that connect them.</p></div><div class="cv-timeline"><article class="cv-job"><div class="cv-job-date"><span>FEB 2025 — NOV 2026</span><i></i></div><div class="cv-job-main"><div class="cv-job-heading"><div><h3>Software Developer</h3><p class="cv-job-company"><img class="cv-company-logo cv-company-logo-svs" src="{{ asset('images/companies/svs.svg') }}" alt="" aria-hidden="true" width="40" height="32" loading="lazy"><span class="cv-company-label">Super Value Store <small>(SVS)</small></span></p></div><span class="cv-job-type">FULL-TIME</span></div><p class="cv-job-copy">Designed, developed, tested, and maintained software applications and systems supporting business operations. Worked on efficient code, technical troubleshooting, database integration, and communication between software and hardware systems.</p><div class="cv-job-tags"><span>Software development</span><span>Databases</span><span>Systems integration</span></div></div></article><article class="cv-job"><div class="cv-job-date"><span>MAY 2021 — JUL 2022</span><i></i></div><div class="cv-job-main"><div class="cv-job-heading"><div><h3>IT Support Officer</h3><p class="cv-job-company"><img class="cv-company-logo cv-company-logo-jti" src="{{ asset('images/companies/jti.svg') }}" alt="" aria-hidden="true" width="40" height="32" loading="lazy"><span class="cv-company-label">Jim Tapako Investment <small>(JTI)</small></span></p></div><span class="cv-job-type">CONTRACT · SHORT-TERM</span></div><p class="cv-job-copy">Troubleshot hardware and software issues, configured and maintained network systems, assisted with IT infrastructure setup, and supported employees to help keep day-to-day operations running smoothly.</p><div class="cv-job-tags"><span>IT support</span><span>Networking</span><span>Infrastructure</span></div></div></article></div></div></section>
<section class="section cv-projects-section" id="projects"><div class="container"><div class="cv-section-top"><div><div class="section-eyebrow"><span>04</span> — PROJECTS</div><h2>Things I’ve helped<br><em>bring to life.</em></h2></div><p>A mix of professional work, open-source projects, and independent product development.</p></div><div class="cv-project-grid"><article class="cv-project-card cv-project-featured"><div class="cv-project-art anerp-art"><div class="project-art-top"><span>ANERP / WORKSPACE</span><span>2026 — PRESENT</span></div><div class="erp-mini"><div class="erp-sidebar"><i></i><i></i><i></i><i></i></div><div class="erp-content"><span>OPERATIONS OVERVIEW</span><b>One view of the whole business.</b><div class="erp-widgets"><i></i><i></i><i></i></div><div class="erp-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div></div></div></div><div class="cv-project-body"><div class="cv-project-meta"><span>ENTERPRISE ERP PLATFORM</span><span>IN DEVELOPMENT</span></div><h3>ANERP</h3><p>Multi-company enterprise resource planning for Papua New Guinea businesses. The implemented foundation brings company and branch workspaces together with inventory and procurement, HR &amp; Payroll, finance, reporting, audit trails, and role-based access controls.</p><p class="cv-project-detail">Laravel 12 · PHP 8.4 · PostgreSQL 17 · Redis · Docker. Designed for self-hosted Ubuntu Server deployment, with a VMware ESXi deployment path. Some procurement, sales, and PNG tax workflows remain under implementation and independent review.</p><div class="cv-project-links"><a href="https://anerp-web.vercel.app" target="_blank" rel="noopener">Open web evaluation <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a><span>GitHub source: private</span></div></div></article><article class="cv-project-card"><div class="cv-project-art bira-art"><span class="project-year">2025</span><div class="bira-mark">B<span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></span></div><span class="bira-caption">TALENT MEETS OPPORTUNITY</span></div><div class="cv-project-body"><div class="cv-project-meta"><span>WEB DEVELOPMENT CONTRACT</span><span>JOB PORTAL</span></div><h3>Bira Consultants</h3><p>A recruitment platform built to connect job seekers with opportunities and help employers find the right people for their teams.</p><div class="cv-project-links"><a href="https://www.biraconsultants.com" target="_blank" rel="noopener">Open preview <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div></div></article><article class="cv-project-card"><div class="cv-project-art grogreen-art"><span class="project-year">2023</span><div class="grogreen-mark">g<span>+</span></div><span class="bira-caption">GROW LOCAL, GROW TOGETHER</span></div><div class="cv-project-body"><div class="cv-project-meta"><span>OPEN SOURCE</span><span>APEC APP CHALLENGE</span></div><h3>Grogreen</h3><p>A small multi-vendor project inspired by the goal of empowering local agricultural micro, small, and medium-sized businesses.</p><div class="cv-project-links"><a href="https://devpost.com/software/grogreen" target="_blank" rel="noopener">Devpost <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a><a href="https://github.com/casndrih/grogreen" target="_blank" rel="noopener">GitHub <i class="ri-github-line cv-link-icon" aria-hidden="true"></i></a></div></div></article><article class="cv-project-card"><div class="cv-project-art myguide-art"><span class="project-year">2021</span><div class="myguide-mark">M<span><i class="ri-map-pin-line" aria-hidden="true"></i></span></div><span class="bira-caption">FIND YOUR WAY THROUGH PNG</span></div><div class="cv-project-body"><div class="cv-project-meta"><span>OPEN SOURCE</span><span>APEC APP CHALLENGE · 5TH WINNER</span></div><h3>MyGuide</h3><p>A place and tour guide for local explorers and international visitors, featuring destinations, descriptions, travel information, and local updates.</p><div class="cv-project-links"><a href="https://devpost.com/software/myguide-fati2g" target="_blank" rel="noopener">Devpost <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a><a href="https://github.com/casndrih/myguide/tree/master" target="_blank" rel="noopener">GitHub <i class="ri-github-line cv-link-icon" aria-hidden="true"></i></a></div></div></article></div></div></section>
<section class="section cv-android-section" id="android"><div class="container"><div class="cv-section-top"><div><div class="section-eyebrow"><span>05</span> — ANDROID PROJECTS</div><h2>Earlier experiments.<br><em>Still part of the story.</em></h2></div><p>These apps are discontinued and are no longer maintained.</p></div><div class="cv-android-grid"><article class="cv-android-card"><div class="android-app-icon firewall-icon"><img src="https://cdn.aptoide.com/imgs/8/5/9/859c5e61ba22f4422df1406c2f3df0cf_icon.png" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></div><div class="android-app-copy"><span>2018 · DISCONTINUED</span><h3>Droid Firewall</h3><p>Non-root firewall for managing app connections over Wi-Fi and mobile data.</p><div class="android-app-facts"><span>100,000+ installs</span><span>Last updated Dec 9, 2020</span><span>API 21+</span></div><a href="https://apkcombo.app/droid-firewall/com.cintel.droidfirewall/" target="_blank" rel="noopener">View app <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div></article><article class="cv-android-card"><div class="android-app-icon optimizer-icon"><img src="https://cdn.aptoide.com/imgs/e/1/c/e1c5559900e718579987a42a2762836b_icon.png" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></div><div class="android-app-copy"><span>2018 · DISCONTINUED</span><h3>Droid Optimizer</h3><p>An Android battery and device performance utility built around Material Design.</p><div class="android-app-facts"><span>1,000+ installs</span><span>Last updated Oct 4, 2018</span><span>API 19+</span></div><a href="https://m.apkpure.com/droid-optimizer/com.cintel.droidoptimizer" target="_blank" rel="noopener">View app <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div></article><article class="cv-android-card"><div class="android-app-icon fairway-icon"><img src="{{ asset('images/android/fairway-file-manager-mark.svg') }}" alt="" loading="lazy" decoding="async"></div><div class="android-app-copy"><span>2018 · DISCONTINUED</span><h3>Fairway File Manager</h3><p>A compact file explorer supporting common file management operations.</p><div class="android-app-facts"><span>1,000+ installs</span><span>Last updated Sep 30, 2018</span><span>API 21+</span></div><a href="https://m.apkpure.com/fairway-file-manager/com.cintel.fairway" target="_blank" rel="noopener">View app ↗</a></div></article></div><div class="cv-account-note"><span>NOTE ON PAST APP DISTRIBUTION</span><p>My Google Play developer account, listed under the name Cintel, was terminated following an Ads Policy violation. The apps shown here are discontinued and I am no longer working on them.</p></div></div></section>
<section class="section cv-education-section" id="education"><div class="container cv-education-grid"><div><div class="section-eyebrow"><span>06</span> — EDUCATION &amp; LEARNING</div><h2>Learning, one<br><em>step at a time.</em></h2><p class="section-lede">A practical learning path shaped by coursework, persistence, and hands-on work.</p><div class="cv-education-note"><span>STUDY NOTE</span><p>I completed the first two semesters of a two-year Architectural Drafting program. Financial hardship prevented me from continuing into the remaining semesters.</p></div></div><div class="cv-education-list"><article><span>2023 — 2025</span><div><h3>Advanced Professional Diploma — IT</h3><p>Datec Learning Centre, UOT · Lae</p></div><i>01</i></article><article><span>2019 — 2020</span><div><h3>Architectural Drafting</h3><p>Semesters 1 &amp; 2 transcripts · National Polytechnic Institute, Lae</p></div><i>02</i></article><article><span>2018</span><div><h3>DODL — Upgrade Transcript</h3><p>National Polytechnic Institute, Lae</p></div><i>03</i></article><article><span>2016 — 2017</span><div><h3>Grade 12 Certificate</h3><p>Bugandi Secondary School, Lae</p></div><i>04</i></article><article><span>2014 — 2015</span><div><h3>Grade 10 Certificate</h3><p>Emmanuel Lutheran School, Lae</p></div><i>05</i></article></div></div></section>
<section class="closing-cta cv-contact-section" id="contact"><div class="container cta-inner"><div class="cta-sun"><i class="ri-sparkling-2-line" aria-hidden="true"></i></div><div class="section-eyebrow"><span>07</span> — LET’S TALK</div><h2>Have a good problem<br>for me to <em>work on?</em></h2><p>I’m open to conversations about software development, infrastructure, and IT support opportunities.</p><div><a href="https://wa.me/81939152" target="_blank" rel="noopener" class="button button-light button-large">Get in touch <span>↗</span></a><a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="cta-secondary">Download CV <span>↓</span></a></div><span class="cta-side-note">CASPER<br>N’DRIH</span></div><div class="cta-bottom-art"><i></i><i></i><i></i><i></i><i></i></div></section>
@endsection
