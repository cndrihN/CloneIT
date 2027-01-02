@extends('cloneit.layout')
@section('content')
<section class="cv-hero" id="top">
  <div class="cv-hero-background-shape cv-hero-background-shape--left" aria-hidden="true"></div>
  <div class="cv-hero-background-shape cv-hero-background-shape--right" aria-hidden="true"></div>
  <div class="container cv-hero-grid">
    <div class="cv-hero-copy">
      <div class="cv-availability-pill"><i aria-hidden="true"></i><span>Available for work</span></div>
      <h1><span class="cv-hero-name">Casper<br>N’drih</span></h1>
      <p class="cv-role">
        <span>Full Stack Developer</span><i aria-hidden="true">|</i>
        <span>Web &amp; Mobile Apps</span><i aria-hidden="true">|</i>
        <span>AI Solutions</span>
      </p>
      <p class="cv-intro">I build modern, scalable and intelligent solutions from concept to deployment.</p>
      <div class="cv-hero-actions">
        <a class="cv-hero-button cv-hero-button--primary" href="https://cndrih-cv.vercel.app/view-cv" target="_blank" rel="noopener">
          <i class="ri-download-2-line" aria-hidden="true"></i><span>Download CV</span><i class="ri-arrow-right-line" aria-hidden="true"></i>
        </a>
        <a class="cv-hero-button cv-hero-button--secondary" href="#contact">
          <i class="ri-send-plane-fill" aria-hidden="true"></i><span>Contact Me</span>
        </a>
      </div>
      <div class="cv-hero-stats" aria-label="Portfolio highlights">
        <div class="cv-hero-stat">
          <i class="ri-code-s-slash-line" aria-hidden="true"></i>
          <strong>5+</strong><span>Projects</span>
        </div>
        <div class="cv-hero-stat">
          <i class="ri-trophy-line" aria-hidden="true"></i>
          <strong>2+</strong><span>Years Experience</span>
        </div>
        <div class="cv-hero-stat">
          <i class="ri-team-line" aria-hidden="true"></i>
          <strong>100%</strong><span>Dedication</span>
        </div>
      </div>
    </div>

    <div class="cv-hero-art-wrap" aria-label="Portrait of Casper N’drih">
      <div class="cv-hero-energy-field" aria-hidden="true">
        <span class="cv-hero-energy-ring cv-hero-energy-ring--one"></span>
        <span class="cv-hero-energy-ring cv-hero-energy-ring--two"></span>
        <span class="cv-hero-energy-particle cv-hero-energy-particle--one"></span>
        <span class="cv-hero-energy-particle cv-hero-energy-particle--two"></span>
        <span class="cv-hero-energy-particle cv-hero-energy-particle--three"></span>
        <span class="cv-hero-energy-particle cv-hero-energy-particle--four"></span>
        <span class="cv-hero-energy-particle cv-hero-energy-particle--five"></span>
      </div>
      <img
        class="cv-hero-portrait"
        data-cv-portrait-base="{{ asset('images/cv-casper-portrait') }}"
        alt="Casper N’drih wearing a dark suit, white shirt and green tie"
        fetchpriority="high"
        decoding="async">
    </div>
  </div>
  <a class="cv-hero-scroll" href="#about"><span>SCROLL DOWN</span><i class="ri-arrow-down-line" aria-hidden="true"></i></a>
</section>
<section class="cv-books-section" id="selected-work">
  <div class="cv-books-heading container">
    <div><span>PORTFOLIO / SELECTED WORK</span><h2>Projects brought to life.</h2></div>
    <p>Explore the work, open each book, and turn through the project details.</p>
  </div>
  <div class="cv-book-scene" data-cv-book-carousel>
  

    <div class="cv-book-stage" role="region" aria-label="Project book collection. Swipe or drag left and right to rotate the books. Use arrow keys when focused." tabindex="0">
      <button class="cv-book cv-book--anerp" type="button" data-book-index="0" aria-label="ANERP project book — author and developer CNdrih" aria-pressed="true" aria-expanded="false">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-inner-pages cv-book-inner-pages--intro cv-book-inner-pages--anerp" role="group" aria-label="ANERP project introduction page">
            <i aria-hidden="true"></i><i aria-hidden="true"></i>
            <span class="cv-book-intro-page">
              <span class="cv-book-intro-kicker">PROJECT 01 / INTRODUCTION</span>
              <strong>ANERP</strong>
              <span class="cv-book-intro-summary">Enterprise tools, brought together.</span>
              <span class="cv-book-intro-copy">A multi-company platform for Papua New Guinea businesses, connecting finance, inventory, procurement, and people operations in one workspace.</span>
              <span class="cv-book-intro-shots">
                <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/finance-light.svg" alt="ANERP finance dashboard preview" loading="lazy" decoding="async">
                <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/inventory-light.svg" alt="ANERP inventory dashboard preview" loading="lazy" decoding="async">
                <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/people-light.svg" alt="ANERP people workspace preview" loading="lazy" decoding="async">
              </span>
              <span class="cv-book-intro-foot">LARAVEL · POSTGRESQL · REDIS</span>
            </span>
          </span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / SELECTED WORK</span><b>01</b></span>
            <span class="cv-book-brand cv-book-brand--anerp"><img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/anerplogo.svg" alt="" loading="lazy"></span>
            <span class="cv-book-title">ANERP</span>
            <span class="cv-book-subtitle">BUSINESS RESOURCE PLATFORM</span>
            
            <span class="cv-book-imprint">FINANCE · OPERATIONS · CONTROL</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>ANERP</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
      <button class="cv-book cv-book--bira" type="button" data-book-index="1" aria-label="Bira — author and developer CNdrih" aria-pressed="false">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          
          <span class="cv-book-inner-pages cv-book-inner-pages--intro cv-book-inner-pages--bira" role="group" aria-label="Bira project introduction page">
            <i aria-hidden="true"></i><i aria-hidden="true"></i>
            <span class="cv-book-intro-page">
              <span class="cv-book-intro-kicker">PROJECT 02 / INTRODUCTION</span>
              <strong class="cv-book-intro-title cv-book-intro-title--bira"><img src="{{ asset('images/projects/bira-logo.svg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"><span>Bira</span></strong>
              <span class="cv-book-intro-summary">Talent meets opportunity.</span>
              <span class="cv-book-intro-copy">A recruitment platform for connecting job seekers with opportunities and helping employers discover, register, and manage candidates.</span>
              
    <span class="cv-book-intro-shots cv-book-intro-shots--single">
      <img src="https://raw.githubusercontent.com/casndrih/BiraConsultant/main/public/images/cover.svg" alt="Bira Consultants recruitment platform artwork" loading="lazy" decoding="async">
    </span>
    <span class="cv-book-intro-tags"><i>Candidate registration</i><i>Employer workflows</i><i>Recruitment</i></span>
              <span class="cv-book-intro-foot">LARAVEL · PHP · TAILWIND CSS</span>
            </span>
          </span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / SELECTED WORK</span><b>02</b></span>
            <span class="cv-book-brand cv-book-brand--bira"><img src="{{ asset('images/projects/bira-logo.svg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"></span>
            <span class="cv-book-title">Bira</span>
            <span class="cv-book-subtitle">TALENT MEETS OPPORTUNITY</span>
            
            <span class="cv-book-imprint">PEOPLE · RECRUITMENT · GROWTH</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>Bira</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
      <button class="cv-book cv-book--grogreen" type="button" data-book-index="2" aria-label="Grogreen — author and developer CNdrih" aria-pressed="false">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          
          <span class="cv-book-inner-pages cv-book-inner-pages--intro cv-book-inner-pages--grogreen" role="group" aria-label="Grogreen project introduction page">
            <i aria-hidden="true"></i><i aria-hidden="true"></i>
            <span class="cv-book-intro-page">
              <span class="cv-book-intro-kicker">PROJECT 03 / INTRODUCTION</span>
              <strong class="cv-book-intro-title cv-book-intro-title--grogreen"><img src="{{ asset('images/projects/growgreen-logo.svg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"><span>Grogreen</span></strong>
              <span class="cv-book-intro-summary">Grow local, grow together.</span>
              <span class="cv-book-intro-copy">A multi-vendor agriculture marketplace concept helping local farmers and small businesses present products, manage orders, and reach more customers.</span>
              
    <span class="cv-book-intro-shots">
      <img src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/074/datas/original.PNG" alt="Grogreen marketplace homepage" loading="lazy" decoding="async">
      <img src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/075/datas/original.PNG" alt="Grogreen vendor orders screen" loading="lazy" decoding="async">
      <img src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/073/datas/original.PNG" alt="Grogreen vendor products screen" loading="lazy" decoding="async">
    </span>
              <span class="cv-book-intro-foot">LARAVEL · TAILWIND CSS · MARKETPLACE</span>
            </span>
          </span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / SELECTED WORK</span><b>03</b></span>
            <span class="cv-book-brand cv-book-brand--grogreen"><img src="{{ asset('images/projects/growgreen-logo.svg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"></span>
            <span class="cv-book-title">Grogreen</span>
            <span class="cv-book-subtitle">GROW LOCAL, GROW TOGETHER</span>
            
            <span class="cv-book-imprint">AGRICULTURE · MARKETPLACE · COMMUNITY</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>Grogreen</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
      <button class="cv-book cv-book--myguide" type="button" data-book-index="3" aria-label="MyGuide — author and developer CNdrih" aria-pressed="false">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          
          <span class="cv-book-inner-pages cv-book-inner-pages--intro cv-book-inner-pages--myguide" role="group" aria-label="MyGuide project introduction page">
            <i aria-hidden="true"></i><i aria-hidden="true"></i>
            <span class="cv-book-intro-page">
              <span class="cv-book-intro-kicker">PROJECT 04 / INTRODUCTION</span>
              <strong>MyGuide</strong>
              <span class="cv-book-intro-summary">Find your way through PNG.</span>
              <span class="cv-book-intro-copy">A destination and tour guide for local explorers and visitors, bringing places, descriptions, travel information, and local discovery together.</span>
              
    <span class="cv-book-intro-shots">
      <img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/screenshot1.jpg" alt="MyGuide destination overview" loading="lazy" decoding="async">
      <img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/screenshot2.jpg" alt="MyGuide travel information" loading="lazy" decoding="async">
      <img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/screenshot3.jpg" alt="MyGuide place details" loading="lazy" decoding="async">
    </span>
              <span class="cv-book-intro-foot">ANDROID · DESTINATIONS · TRAVEL</span>
            </span>
          </span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / SELECTED WORK</span><b>04</b></span>
            <span class="cv-book-brand cv-book-brand--myguide"><img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/ic_launcher-web.png" alt="" loading="lazy"></span>
            <span class="cv-book-title">MyGuide</span>
            <span class="cv-book-subtitle">FIND YOUR WAY THROUGH PNG</span>
            
            <span class="cv-book-imprint">DESTINATIONS · DISCOVERY · TRAVEL</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>MyGuide</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
      <button class="cv-book cv-book--oreshnik" type="button" data-book-index="4" aria-label="Oreshnik — author and developer CNdrih" aria-pressed="false">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          
          <span class="cv-book-inner-pages cv-book-inner-pages--intro cv-book-inner-pages--oreshnik" role="group" aria-label="Oreshnik project introduction page">
            <i aria-hidden="true"></i><i aria-hidden="true"></i>
            <span class="cv-book-intro-page">
              <span class="cv-book-intro-kicker">PROJECT 05 / INTRODUCTION</span>
              <strong>Oreshnik</strong>
              <span class="cv-book-intro-summary">An AI workspace built to act.</span>
              <span class="cv-book-intro-copy">An Android assistant workspace bringing AI conversations, project context, tools, and persistent memory together for practical agent workflows.</span>
              
    <span class="cv-book-intro-mock" aria-label="Oreshnik assistant interface preview">
      <span class="cv-book-mock-top"><b>ORESHNIK</b><i>● ONLINE</i></span>
      <span class="cv-book-mock-row"><i>✳</i><b>How can I help today?</b></span>
      <span class="cv-book-mock-message">Review project files and plan the next steps.</span>
      <span class="cv-book-mock-tool"><i>⌘</i><span><b>Tool execution</b><small>Workspace · Files · Memory</small></span><em>READY</em></span>
      <span class="cv-book-mock-bottom"><i></i><i></i><i></i><i></i></span>
    </span>
              <span class="cv-book-intro-foot">ANDROID · AI · TOOLS · MEMORY</span>
            </span>
          </span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / SELECTED WORK</span><b>05</b></span>
            <span class="cv-book-brand cv-book-brand--oreshnik"><img src="https://raw.githubusercontent.com/cndrihN/Oreshnik/main/branding/oreshnik-icon.svg" alt="" loading="lazy"></span>
            <span class="cv-book-title">Oreshnik</span>
            <span class="cv-book-subtitle">AI ASSISTANT & AGENT WORKSPACE</span>
            
            <span class="cv-book-imprint">ANDROID · AUTOMATION · INTELLIGENCE</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>Oreshnik</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
      <button class="cv-book cv-book--cnai" type="button" data-book-index="5" aria-label="CNAI — Android AI agent and Linux workstation" aria-pressed="false">
        <span class="cv-book-object">
          <span class="cv-book-pages" aria-hidden="true"></span>
          <span class="cv-book-inner-pages cv-book-inner-pages--intro cv-book-inner-pages--cnai" role="group" aria-label="CNAI project introduction page">
            <i aria-hidden="true"></i><i aria-hidden="true"></i>
            <span class="cv-book-intro-page">
              <span class="cv-book-intro-kicker">PROJECT 06 / INTRODUCTION</span>
              <strong class="cv-book-intro-title cv-book-intro-title--cnai"><img src="{{ asset('images/projects/cnai-logo.svg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"><span>CNAI</span></strong>
              <span class="cv-book-intro-summary">Your Android AI agent and Linux workstation.</span>
              <span class="cv-book-intro-copy">An open-source Android AI agent connecting language models with device actions, apps, files, browser, terminal and ARM64 Linux environments.</span>
              <span class="cv-book-intro-shots">
                <img src="https://raw.githubusercontent.com/cndrihN/cnai/main/docs/Screenshots/chat_breeno_analysis.jpg" alt="CNAI AI conversation interface" loading="lazy" decoding="async">
                <img src="https://raw.githubusercontent.com/cndrihN/cnai/main/docs/Screenshots/terminal_tui.jpg" alt="CNAI terminal interface" loading="lazy" decoding="async">
                <img src="https://raw.githubusercontent.com/cndrihN/cnai/main/docs/Screenshots/virtual_display_preview.jpg" alt="CNAI virtual Linux desktop preview" loading="lazy" decoding="async">
              </span>
              <span class="cv-book-intro-foot">KOTLIN · ANDROID · ARM64 LINUX</span>
            </span>
          </span>
          <span class="cv-book-spine" aria-hidden="true"></span>
          <span class="cv-book-front">
            <span class="cv-book-overline"><span>CNDRIH / SELECTED WORK</span><b>06</b></span>
            <span class="cv-book-brand cv-book-brand--cnai"><img src="{{ asset('images/projects/cnai-logo.svg') }}" alt="" aria-hidden="true" loading="lazy" decoding="async"></span>
            <span class="cv-book-title">CNAI</span>
            <span class="cv-book-subtitle">ANDROID AI AGENT &amp; LINUX WORKSTATION</span>
            
            <span class="cv-book-imprint">ANDROID · AGENTS · LINUX</span>
          </span>
          <span class="cv-book-back" aria-hidden="true"><b>CNAI</b><small>CNdrih · Project Series</small></span>
        </span>
      </button>
    </div>
    <div class="cv-book-caption" aria-hidden="true"><span>PROJECT COLLECTION</span><span class="cv-book-count" data-book-count>01 / 06</span><b>SWIPE OR DRAG TO TURN PAGES</b></div>
    <span class="cv-book-live" data-book-live aria-live="polite" aria-atomic="true"></span>
  </div>
</section>


<section class="section cv-about-section" id="about"><div class="container cv-about-grid"><div class="section-eyebrow"><span>01</span> — A LITTLE ABOUT ME</div><div><h2>Self-taught.<br><em>Built by doing.</em></h2><p class="section-lede">I’m a highly motivated full-stack developer who enjoys designing and building scalable, user-friendly web applications and Android apps. My path into technology wasn’t through a computer science degree; I learned through hands-on practice, problem-solving, and making use of online resources.</p><p class="cv-about-more">Over the years, I’ve worked across frontend, backend, and Android development, alongside IT support and network administration. I adapt quickly, care about the details, and like turning complicated problems into useful, dependable experiences.</p><div class="cv-about-note"><span>MY APPROACH</span><b>Stay curious. Solve the real problem. Keep making it better.</b></div></div></div></section>
<section class="section cv-skills-section cv-tech-strip" id="skills" aria-label="Technologies and tools">
  <div class="container">
    <div class="cv-tech-heading">
      <span class="cv-strip-label"><span class="cv-tech-step">02</span> TECHNOLOGIES &amp; TOOLS</span>
      <span class="cv-tech-hint">THE STACK BEHIND MY WORK</span>
    </div>
    <div class="cv-tech-marquee" role="region" aria-label="Technology logos moving from right to left">
      <div class="cv-tech-track">
        <div class="cv-tech-set">
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript logo" loading="lazy" decoding="async"></span><span>JavaScript</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript logo" loading="lazy" decoding="async"></span><span>TypeScript</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP logo" loading="lazy" decoding="async"></span><span>PHP</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo" loading="lazy" decoding="async"></span><span>Python</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="SQL / MySQL logo" loading="lazy" decoding="async"></span><span>SQL / MySQL</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java logo" loading="lazy" decoding="async"></span><span>Java</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg" alt="Kotlin logo" loading="lazy" decoding="async"></span><span>Kotlin</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg" alt="C++ logo" loading="lazy" decoding="async"></span><span>C++</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js logo" loading="lazy" decoding="async"></span><span>Node.js</span></div>
          
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel logo" loading="lazy" decoding="async"></span><span>Laravel</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React logo" loading="lazy" decoding="async"></span><span>React</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg" alt="Next.js logo" loading="lazy" decoding="async"></span><span>Next.js</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" alt="Vue.js logo" loading="lazy" decoding="async"></span><span>Vue.js</span></div>

          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg" alt="Swift logo" loading="lazy" decoding="async"></span><span>Swift</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/objectivec/objectivec-plain.svg" alt="Objective-C logo" loading="lazy" decoding="async"></span><span>Objective-C</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="HTML5 logo" loading="lazy" decoding="async"></span><span>HTML5</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS3 logo" loading="lazy" decoding="async"></span><span>CSS3</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS logo" loading="lazy" decoding="async"></span><span>Tailwind CSS</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git logo" loading="lazy" decoding="async"></span><span>Git</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg" alt="Docker logo" loading="lazy" decoding="async"></span><span>Docker</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.simpleicons.org/vercel" alt="Vercel logo" loading="lazy" decoding="async"></span><span>Vercel</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.simpleicons.org/render/46E3B7" alt="Render logo" loading="lazy" decoding="async"></span><span>Render</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linux/linux-original.svg" alt="Linux logo" loading="lazy" decoding="async"></span><span>Linux</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/android/android-original.svg" alt="Android logo" loading="lazy" decoding="async"></span><span>Android</span></div>
        </div>
        <div class="cv-tech-set" aria-hidden="true">
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript logo" loading="lazy" decoding="async"></span><span>JavaScript</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/typescript/typescript-original.svg" alt="TypeScript logo" loading="lazy" decoding="async"></span><span>TypeScript</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP logo" loading="lazy" decoding="async"></span><span>PHP</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo" loading="lazy" decoding="async"></span><span>Python</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="SQL / MySQL logo" loading="lazy" decoding="async"></span><span>SQL / MySQL</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java logo" loading="lazy" decoding="async"></span><span>Java</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg" alt="Kotlin logo" loading="lazy" decoding="async"></span><span>Kotlin</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg" alt="C++ logo" loading="lazy" decoding="async"></span><span>C++</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js logo" loading="lazy" decoding="async"></span><span>Node.js</span></div>
          
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel logo" loading="lazy" decoding="async"></span><span>Laravel</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React logo" loading="lazy" decoding="async"></span><span>React</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nextjs/nextjs-original.svg" alt="Next.js logo" loading="lazy" decoding="async"></span><span>Next.js</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vuejs/vuejs-original.svg" alt="Vue.js logo" loading="lazy" decoding="async"></span><span>Vue.js</span></div>

          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg" alt="Swift logo" loading="lazy" decoding="async"></span><span>Swift</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/objectivec/objectivec-plain.svg" alt="Objective-C logo" loading="lazy" decoding="async"></span><span>Objective-C</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="HTML5 logo" loading="lazy" decoding="async"></span><span>HTML5</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS3 logo" loading="lazy" decoding="async"></span><span>CSS3</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS logo" loading="lazy" decoding="async"></span><span>Tailwind CSS</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git logo" loading="lazy" decoding="async"></span><span>Git</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg" alt="Docker logo" loading="lazy" decoding="async"></span><span>Docker</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.simpleicons.org/vercel" alt="Vercel logo" loading="lazy" decoding="async"></span><span>Vercel</span></div><div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.simpleicons.org/render/46E3B7" alt="Render logo" loading="lazy" decoding="async"></span><span>Render</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linux/linux-original.svg" alt="Linux logo" loading="lazy" decoding="async"></span><span>Linux</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/android/android-original.svg" alt="Android logo" loading="lazy" decoding="async"></span><span>Android</span></div>
        </div>
      </div>
    
  </div>
  </div>
</section>
<section class="section cv-experience-section" id="experience"><div class="container"><div class="cv-section-top"><div><div class="section-eyebrow"><span>03</span> — WHERE I’VE WORKED</div><h2>Experience that<br><em>keeps me learning.</em></h2></div><p>Software, people, and the systems that connect them.</p></div><div class="cv-timeline" data-cv-experience-timeline><article class="cv-job" data-experience-step="01"><i class="cv-job-step" aria-hidden="true">01</i><div class="cv-job-main"><div class="cv-job-date"><span>FEB 2025 — NOV 2026</span></div><div class="cv-job-heading"><div><h3>Software Developer</h3><p class="cv-job-company"><img class="cv-company-logo cv-company-logo-svs" src="{{ asset('images/companies/svs.svg') }}" alt="" aria-hidden="true" width="40" height="32" loading="lazy"><span class="cv-company-label">Super Value Store <small>(SVS)</small></span></p></div><span class="cv-job-type">FULL-TIME</span></div><p class="cv-job-copy">Designed, developed, tested, and maintained software applications and systems supporting business operations. Worked on efficient code, technical troubleshooting, database integration, and communication between software and hardware systems.</p><div class="cv-job-tags"><span>Software development</span><span>Databases</span><span>Systems integration</span></div></div></article><article class="cv-job" data-experience-step="02"><i class="cv-job-step" aria-hidden="true">02</i><div class="cv-job-main"><div class="cv-job-date"><span>MAY 2021 — JUL 2022</span></div><div class="cv-job-heading"><div><h3>IT Support Officer</h3><p class="cv-job-company"><img class="cv-company-logo cv-company-logo-jti" src="{{ asset('images/companies/jti.svg') }}" alt="" aria-hidden="true" width="40" height="32" loading="lazy"><span class="cv-company-label">Jim Tapako Investment <small>(JTI)</small></span></p></div><span class="cv-job-type">CONTRACT · SHORT-TERM</span></div><p class="cv-job-copy">Troubleshot hardware and software issues, configured and maintained network systems, assisted with IT infrastructure setup, and supported employees to help keep day-to-day operations running smoothly.</p><div class="cv-job-tags"><span>IT support</span><span>Networking</span><span>Infrastructure</span></div></div></article></div></div></section>
<section class="section cv-projects-section" id="projects">
  <div class="container">
    <div class="cv-section-top">
      <div>
        <div class="section-eyebrow"><span>04</span> — PROJECTS</div>
        <h2>Things I’ve helped<br><em>bring to life.</em></h2>
      </div>
      <p>A mix of professional work, open-source projects, and independent product development.</p>
    </div>

    <div class="cv-project-grid cv-project-grid--showcase">
      <article class="cv-project-card project-svs svs-project-card">
        <a class="svs-card-link" href="/projects/infrastructure-svs" aria-label="Explore Infrastructure - SVS project">
          <div class="cv-project-art cv-project-preview svs-art">
            <div class="svs-art-top"><span>SVS / NETWORK INFRASTRUCTURE</span><span>2025 — 2026</span></div>
            <div class="svs-art-network">
              <span class="svs-art-node svs-art-kokopo"><i></i><b>KOKOPO</b><small>STARLINK</small></span>
              <span class="svs-art-node svs-art-lae"><i></i><b>LAE HO</b><small>RB1100AHx4</small></span>
              <span class="svs-art-node svs-art-hagen"><i></i><b>HAGEN</b><small>STARLINK</small></span>
              <span class="svs-art-link svs-link-one"></span><span class="svs-art-link svs-link-two"></span><span class="svs-art-pulse"></span>
            </div>
            <div class="svs-art-foot"><span>WIREGUARD VPN</span><span>3 CONNECTED SITES</span></div>
          </div>
        </a>
        <div class="cv-project-body">
          <div class="cv-project-meta"><span>IT INFRASTRUCTURE</span><span>NETWORK DESIGN</span></div>
          <h3 class="cv-project-title">Infrastructure - SVS</h3>
          <p>Starlink WAN and WireGuard VPN connecting Kokopo and Hagen branches with Lae Head Office through a central MikroTik RB1100AHx4 hub. Explore installation coordinates, interactive 3D site models, rooftop Starlink equipment, satellite map and network topology.</p>
          <div class="cv-project-links"><a href="/projects/infrastructure-svs">Explore 3D topology <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a><span>STARLINK · MIKROTIK · WIREGUARD</span></div>
        </div>
      </article>

      <article class="cv-project-card cv-project-featured project-anerp">
        <div class="cv-project-art cv-project-preview cv-project-preview--anerp">
          <div class="cv-browser-bar"><span class="cv-browser-dots"><i></i><i></i><i></i></span><span>anerp-web.vercel.app</span><a href="https://anerp-web.vercel.app" target="_blank" rel="noopener" aria-label="Open ANERP website">↗</a></div>
          <div class="cv-preview-screen cv-preview-screen--anerp">
            <iframe title="ANERP live website preview" src="https://anerp-web.vercel.app/" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" sandbox="allow-scripts allow-forms allow-same-origin allow-popups"></iframe>
          </div>
          <div class="cv-preview-fallback cv-preview-fallback--anerp" aria-hidden="true">
            <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/finance-light.svg" alt="" loading="lazy">
          </div>
          <div class="cv-preview-strip">
            <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/finance-light.svg" alt="ANERP finance workspace screenshot" loading="lazy">
            <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/inventory-light.svg" alt="ANERP inventory workspace screenshot" loading="lazy">
            <img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/platform-previews/people-light.svg" alt="ANERP people workspace screenshot" loading="lazy">
          </div>
        </div>
        <div class="cv-project-body">
          <div class="cv-project-meta"><span>ENTERPRISE ERP PLATFORM</span><span>IN DEVELOPMENT</span></div>
          <h3 class="cv-project-title"><span class="cv-project-logo cv-project-logo--anerp"><img src="https://raw.githubusercontent.com/cndrihX/ANERP-WEB/main/public/anerplogo.svg" alt="ANERP logo" loading="lazy"></span>ANERP</h3>
          <p>Multi-company enterprise resource planning for Papua New Guinea businesses. The implemented foundation brings company and branch workspaces together with inventory and procurement, HR &amp; Payroll, finance, reporting, audit trails, and role-based access controls.</p>
          <p class="cv-project-detail">Laravel 12 · PHP 8.4 · PostgreSQL 17 · Redis · Docker. Designed for self-hosted Ubuntu Server deployment, with a VMware ESXi deployment path. Some procurement, sales, and PNG tax workflows remain under implementation and independent review.</p>
          <div class="cv-project-links"><a href="https://anerp-web.vercel.app" target="_blank" rel="noopener">Open web evaluation <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a><span>GitHub source: private</span></div>
        </div>
      </article>

      <article class="cv-project-card project-cnai">
        <div class="cv-project-art cv-project-preview cv-project-preview--cnai">
          <div class="cv-browser-bar"><span class="cv-browser-dots"><i></i><i></i><i></i></span><span>CNAI / ANDROID AI AGENT</span><a href="https://github.com/cndrihN/cnai" target="_blank" rel="noopener" aria-label="Open CNAI GitHub repository">↗</a></div>
          <div class="cv-cnai-shots">
            <img src="https://raw.githubusercontent.com/cndrihN/cnai/main/docs/Screenshots/chat_breeno_analysis.jpg" alt="CNAI AI conversation and analysis screen" loading="lazy" decoding="async">
            <img src="https://raw.githubusercontent.com/cndrihN/cnai/main/docs/Screenshots/terminal_tui.jpg" alt="CNAI terminal and tool workspace" loading="lazy" decoding="async">
            <img src="https://raw.githubusercontent.com/cndrihN/cnai/main/docs/Screenshots/virtual_display_preview.jpg" alt="CNAI virtual Linux desktop screen" loading="lazy" decoding="async">
          </div>
        </div>
        <div class="cv-project-body">
          <div class="cv-project-meta"><span>OPEN SOURCE</span><span>ANDROID AI AGENT</span></div>
          <h3 class="cv-project-title"><span class="cv-project-logo cv-project-logo--cnai"><img src="{{ asset('images/projects/cnai-logo.svg') }}" alt="CNAI app logo" loading="lazy" decoding="async"></span>CNAI</h3>
          <p>An open-source Android AI agent that connects language models to phone actions, apps, files, browser, terminal and Linux environments. It brings together tool execution, device automation, persistent context, MCP and Skills support, and an ARM64 Linux workstation on Android.</p>
          <p class="cv-project-detail">Kotlin · Android 11+ · ARM64. Includes an Ubuntu 26.04.1 desktop image, with Debian 13 and Alpine 3.24.1 environments. Optional Root and Accessibility capabilities depend on device support and permissions.</p>
          <div class="cv-project-links"><a href="https://github.com/cndrihN/cnai" target="_blank" rel="noopener">GitHub <i class="ri-github-line cv-link-icon" aria-hidden="true"></i></a><a href="https://github.com/cndrihN/cnai/releases" target="_blank" rel="noopener">Releases <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div>
        </div>
      </article>

      <article class="cv-project-card project-bira">
        <div class="cv-project-art cv-project-preview cv-project-preview--bira">
          <div class="cv-browser-bar"><span class="cv-browser-dots"><i></i><i></i><i></i></span><span>biraconsultants.com</span><a href="https://www.biraconsultants.com" target="_blank" rel="noopener" aria-label="Open Bira Consultants website">↗</a></div>
          <div class="cv-preview-screen cv-preview-screen--bira">
            <iframe title="Bira Consultants live website preview" src="https://www.biraconsultants.com/" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" sandbox="allow-scripts allow-forms allow-same-origin allow-popups"></iframe>
            <div class="cv-bira-preview-fallback" aria-hidden="true"><img src="https://raw.githubusercontent.com/casndrih/BiraConsultant/main/public/images/cover.svg" alt="" loading="lazy"><small>TALENT MEETS OPPORTUNITY</small></div>
          </div>
        </div>
        <div class="cv-project-body">
          <div class="cv-project-meta"><span>WEB DEVELOPMENT CONTRACT</span><span>RECRUITMENT</span></div>
          <h3 class="cv-project-title"><span class="cv-project-logo cv-project-logo--bira"><img src="{{ asset('images/projects/bira-logo.svg') }}" alt="Bira Consultants logo" loading="lazy" decoding="async"></span>Bira Consultants</h3>
          <p>A recruitment platform built to connect job seekers with opportunities and help employers find the right people for their teams.</p>
          <div class="cv-project-links"><a href="https://www.biraconsultants.com" target="_blank" rel="noopener">Open website <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div>
        </div>
      </article>

      <article class="cv-project-card project-grogreen">
        <div class="cv-project-art cv-project-preview cv-project-preview--grogreen">
          <div class="cv-browser-bar"><span class="cv-browser-dots"><i></i><i></i><i></i></span><span>GROGREEN / PROJECT GALLERY</span><a href="https://devpost.com/software/grogreen" target="_blank" rel="noopener" aria-label="Open Grogreen project gallery">↗</a></div>
          <div class="cv-preview-screen cv-preview-screen--grogreen">
            <img class="cv-grogreen-main-shot" src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/074/datas/original.PNG" alt="Grogreen multi-vendor marketplace homepage screenshot" loading="lazy" decoding="async">
          </div>
          <div class="cv-preview-strip">
            <img src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/072/datas/original.PNG" alt="Grogreen user profile screenshot" loading="lazy" decoding="async">
            <img src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/075/datas/original.PNG" alt="Grogreen vendor orders screenshot" loading="lazy" decoding="async">
            <img src="https://d112y698adiu2z.cloudfront.net/photos/production/software_photos/002/493/073/datas/original.PNG" alt="Grogreen vendor products screenshot" loading="lazy" decoding="async">
          </div>
        </div>
        <div class="cv-project-body">
          <div class="cv-project-meta"><span>OPEN SOURCE</span><span>APEC APP CHALLENGE</span></div>
          <h3 class="cv-project-title"><span class="cv-project-logo cv-project-logo--grogreen"><img src="{{ asset('images/projects/growgreen-logo.svg') }}" alt="Grogreen Greenleaf logo" loading="lazy" decoding="async"></span>Grogreen</h3>
          <p>A multi-vendor marketplace concept designed to help local agricultural micro, small, and medium-sized businesses reach a wider digital customer base.</p>
          <p class="cv-project-detail">Laravel · Tailwind CSS. The project is partially complete and was submitted to the 2023 APEC App Challenge.</p>
          <div class="cv-project-links"><a href="https://devpost.com/software/grogreen" target="_blank" rel="noopener">Project story <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a><a href="https://github.com/casndrih/grogreen" target="_blank" rel="noopener">GitHub <i class="ri-github-line cv-link-icon" aria-hidden="true"></i></a></div>
        </div>
      </article>

      <article class="cv-project-card project-myguide">
        <div class="cv-project-art cv-project-preview cv-project-preview--myguide">
          <div class="cv-browser-bar"><span class="cv-browser-dots"><i></i><i></i><i></i></span><span>MYGUIDE / ANDROID APP</span><a href="https://github.com/casndrih/MyGuide" target="_blank" rel="noopener" aria-label="Open MyGuide source repository">↗</a></div>
          <div class="cv-myguide-shots">
            <img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/screenshot1.jpg" alt="MyGuide app screenshot — destination overview" loading="lazy" decoding="async">
            <img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/screenshot2.jpg" alt="MyGuide app screenshot — travel information" loading="lazy" decoding="async">
            <img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/screenshot3.jpg" alt="MyGuide app screenshot — place details" loading="lazy" decoding="async">
          </div>
        </div>
        <div class="cv-project-body">
          <div class="cv-project-meta"><span>ANDROID &amp; WEB-MANAGED GUIDE</span><span>OPEN SOURCE</span></div>
          <h3 class="cv-project-title"><span class="cv-project-logo cv-project-logo--myguide"><img src="https://raw.githubusercontent.com/casndrih/MyGuide/main/ic_launcher-web.png" alt="MyGuide app icon" loading="lazy"></span>MyGuide</h3>
          <p>A place and tour guide for local explorers and international visitors, featuring destinations, descriptions, travel information, and local updates for Papua New Guinea.</p>
          <div class="cv-project-links"><a href="https://github.com/casndrih/MyGuide" target="_blank" rel="noopener">GitHub <i class="ri-github-line cv-link-icon" aria-hidden="true"></i></a><a href="https://devpost.com/software/myguide-fati2g" target="_blank" rel="noopener">Devpost <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div>
        </div>
      </article>
    </div>
  </div>
</section>
<section class="section cv-android-section" id="android"><div class="container"><div class="cv-section-top"><div><div class="section-eyebrow"><span>05</span> — ANDROID PROJECTS</div><h2>Earlier experiments.<br><em>Still part of the story.</em></h2></div><p>These apps are discontinued and are no longer maintained.</p></div><div class="cv-android-grid"><article class="cv-android-card"><div class="android-app-icon firewall-icon"><img src="https://cdn.aptoide.com/imgs/8/5/9/859c5e61ba22f4422df1406c2f3df0cf_icon.png" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></div><div class="android-app-copy"><span>2018 · DISCONTINUED</span><h3>Droid Firewall</h3><p>Non-root firewall for managing app connections over Wi-Fi and mobile data.</p><div class="android-app-facts"><span>100,000+ installs</span><span>Last updated Dec 9, 2020</span><span>API 21+</span></div><a href="https://apkcombo.app/droid-firewall/com.cintel.droidfirewall/" target="_blank" rel="noopener">View app <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div></article><article class="cv-android-card"><div class="android-app-icon optimizer-icon"><img src="https://image.winudf.com/v2/image/Y29tLmNpbnRlbC5kcm9pZG9wdGltaXplcl9pY29uXzE1Mzg0Mjg5NzJfMDcx/icon.webp?w=280&amp;fakeurl=1&amp;type=.webp" alt="Droid Optimizer app icon" loading="lazy" decoding="async" referrerpolicy="no-referrer"></div><div class="android-app-copy"><span>2018 · DISCONTINUED</span><h3>Droid Optimizer</h3><p>An Android battery and device performance utility built around Material Design.</p><div class="android-app-facts"><span>1,000+ installs</span><span>Last updated Oct 4, 2018</span><span>API 19+</span></div><a href="https://m.apkpure.com/droid-optimizer/com.cintel.droidoptimizer" target="_blank" rel="noopener">View app <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div></article><article class="cv-android-card"><div class="android-app-icon fairway-icon"><img src="https://image.winudf.com/v2/image/Y29tLmNpbnRlbC5mYWlyd2F5X2ljb25fMTUzODY2ODM1OV8wMDU/icon.webp?w=280&amp;fakeurl=1&amp;type=.webp" alt="Fairway File Manager app icon" loading="lazy" decoding="async" referrerpolicy="no-referrer"></div><div class="android-app-copy"><span>2018 · DISCONTINUED</span><h3>Fairway File Manager</h3><p>A compact file explorer supporting common file management operations.</p><div class="android-app-facts"><span>1,000+ installs</span><span>Last updated Sep 30, 2018</span><span>API 21+</span></div><a href="https://m.apkpure.com/fairway-file-manager/com.cintel.fairway" target="_blank" rel="noopener">View app ↗</a></div></article></div><div class="cv-account-note"><span>NOTE ON PAST APP DISTRIBUTION</span><p>My Google Play developer account, listed under the name Cintel, was terminated following an Ads Policy violation. The apps shown here are discontinued and I am no longer working on them.</p></div></div></section>
<section class="section cv-education-section" id="education"><div class="container cv-education-grid"><div><div class="section-eyebrow"><span>06</span> — EDUCATION &amp; LEARNING</div><h2>Learning, one<br><em>step at a time.</em></h2><p class="section-lede">A practical learning path shaped by coursework, persistence, and hands-on work.</p><div class="cv-education-note"><span>STUDY NOTE</span><p>I completed the first two semesters of a two-year Architectural Drafting program. Financial hardship prevented me from continuing into the remaining semesters.</p></div></div><div class="cv-education-list" data-cv-education-timeline>
  <article data-education-step="01"><span>2023 — 2025</span><div><h3>Advanced Professional Diploma — IT</h3><p>Datec Learning Centre, UOT · Lae</p></div><i>01</i></article>
  <article data-education-step="02"><span>2019 — 2020</span><div><h3>Architectural Drafting</h3><p>Semesters 1 &amp; 2 transcripts · National Polytechnic Institute, Lae</p></div><i>02</i></article>
  <article data-education-step="03"><span>2018</span><div><h3>DODL — Upgrade Transcript</h3><p>National Polytechnic Institute, Lae</p></div><i>03</i></article>
  <article data-education-step="04"><span>2016 — 2017</span><div><h3>Grade 12 Certificate</h3><p>Bugandi Secondary School, Lae</p></div><i>04</i></article>
  <article data-education-step="05"><span>2014 — 2015</span><div><h3>Grade 10 Certificate</h3><p>Emmanuel Lutheran School, Lae</p></div><i>05</i></article>
</div></div></section>
<section class="closing-cta cv-contact-section" id="contact"><div class="container cta-inner"><div class="cta-sun"><i class="ri-sparkling-2-line" aria-hidden="true"></i></div><div class="section-eyebrow"><span>07</span> — LET’S TALK</div><h2>Have a good problem<br>for me to <em>work on?</em></h2><p>I’m open to conversations about software development, infrastructure, and IT support opportunities.</p><div class="cv-contact-actions"><a href="https://wa.me/81939152" target="_blank" rel="noopener" class="button button-light button-large cv-contact-primary">Get in touch <span>↗</span></a><a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="cta-secondary cv-contact-download">Download CV <span>↓</span></a></div><span class="cta-side-note">CASPER<br>N’DRIH</span></div><div class="cta-bottom-art"><i></i><i></i><i></i><i></i><i></i></div></section>
@push('scripts')
<script>
(() => {
  const initializeTimeline = (timelineSelector, stepSelector) => {
    const timeline = document.querySelector(timelineSelector);
    if (!timeline) return;

    const connectorSteps = Array.from(
      timeline.querySelectorAll(stepSelector)
    ).slice(0, -1);

    if (!connectorSteps.length) return;

    const prefersReducedMotion = window.matchMedia(
      '(prefers-reduced-motion: reduce)'
    ).matches;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      connectorSteps.forEach((step) => step.classList.add('is-line-active'));
      return;
    }

    // Draw the connector while its current step passes through the viewport
    // focus band. Scrolling upward or away reverses the same transition.
    const timelineObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        entry.target.classList.toggle('is-line-active', entry.isIntersecting);
      });
    }, {
      root: null,
      rootMargin: '-44% 0px -44% 0px',
      threshold: 0
    });

    connectorSteps.forEach((step) => timelineObserver.observe(step));
  };

  initializeTimeline('[data-cv-education-timeline]', '[data-education-step]');
  initializeTimeline('[data-cv-experience-timeline]', '[data-experience-step]');
})();</script>
@endpush

@endsection
