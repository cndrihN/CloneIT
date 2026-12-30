@extends('cloneit.layout')
@section('content')
<section class="cv-hero" id="top">
  <div class="cv-hero-lottie" data-cv-hero-lottie aria-hidden="true"></div>
  <svg class="cv-hero-watermark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 525" aria-hidden="true" focusable="false">
    <path fill="#9CA3AF" d="M280.91 6.23L227.84 41.08L259.26 77.82L267.48 74.34L237.01 42Z M356.28 6.23L409.34 41.08L377.92 77.82L369.7 74.34L400.18 42Z M318.59 21.16L312.51 27.26V56.66L318.59 54.14L324.68 56.66V27.26Z M310.38 29.37L267.61 72.15L269.13 73.65L293.2 64.07L310.38 46.89Z M326.8 29.37L369.57 72.15L368.06 73.65L343.99 64.07L326.8 46.89Z M318.59 55.96L260.22 78.94L268.7 88.86L312.51 71.61V254.97H138V148.99L125.65 141.21V382.1L138 374.32V268.34H312.51V451.7L268.7 434.45L260.22 444.37L318.59 467.35L376.97 444.37L368.48 434.45L324.68 451.7V268.34H499.19V374.32L511.54 382.1V141.21L499.19 148.99V254.97H324.68V71.61L368.48 88.86L376.97 78.94Z M266.59 89.65L258.16 79.75L134.9 128.27L147.7 136.52L266.05 89.98Z M370.6 89.65L379.03 79.75L502.29 128.27L489.48 136.52L371.14 89.98Z M269.69 90.01L310.38 137.59V119.87L278.86 86.42Z M367.5 90.01L326.8 137.59V119.87L358.32 86.42Z M265.71 91.56L236.97 102.79L181.14 158.62L191.69 165.57Z M371.48 91.56L400.22 102.79L456.04 158.62L445.49 165.57Z M125.65 131.91V138.99L247.82 218.63L256.59 209.6L133.03 129.02Z M511.54 131.91V138.99L389.36 218.63L380.59 209.6L504.16 129.02Z M310.38 158.6L215.96 253.13H233.48L310.38 176.11Z M326.8 158.6L421.22 253.13H403.7L326.8 176.11Z M169.92 169.84L140.18 199.58V217.08L180.29 176.98Z M467.27 169.84L497 199.58V217.08L456.89 176.98Z M29 221.91L49.87 203.35L121.63 260.27H123.89V247.71L49.62 199.65Z M608.19 221.91L587.31 203.35L515.55 260.27H513.3V247.71L587.56 199.65Z M123.89 215.88L105.87 233.89L116.36 240.9L123.89 233.38Z M513.3 215.88L531.31 233.89L520.82 240.9L513.3 233.38Z M261.55 227.58L300.98 253.13H311.16V245.19L270.4 218.6Z M375.64 227.58L336.2 253.13H326.03V245.19L366.79 218.6Z M96.89 242.88L78.11 261.65L96.89 280.43L106.61 272.65L95.61 261.65L106.61 250.66Z M540.29 242.88L559.07 261.65L540.29 280.43L530.58 272.65L541.57 261.65L530.58 250.66Z M29 301.4L49.87 319.96L121.63 263.04H123.89V275.6L49.62 323.66Z M608.19 301.4L587.31 319.96L515.55 263.04H513.3V275.6L587.56 323.66Z M310.38 364.71L215.96 270.18H233.48L310.38 347.2Z M261.55 295.73L300.98 270.18H311.16V278.12L270.4 304.7Z M375.64 295.73L336.2 270.18H326.03V278.12L366.79 304.7Z M326.8 364.71L421.22 270.18H403.7L326.8 347.2Z M123.89 307.43L105.87 289.41L116.36 282.41L123.89 289.93Z M513.3 307.43L531.31 289.41L520.82 282.41L513.3 289.93Z M125.65 391.4V384.32L247.82 304.68L256.59 313.71L133.03 394.29Z M511.54 391.4V384.32L389.36 304.68L380.59 313.71L504.16 394.29Z M169.92 353.46L140.18 323.73V306.23L180.29 346.33Z M467.27 353.46L497 323.73V306.23L456.89 346.33Z M265.71 431.75L236.97 420.52L181.14 364.69L191.69 357.74Z M371.48 431.75L400.22 420.52L456.04 364.69L445.49 357.74Z M269.69 433.3L310.38 385.72V403.44L278.86 436.89Z M367.5 433.3L326.8 385.72V403.44L358.32 436.89Z M266.59 433.66L258.16 443.56L134.9 395.04L147.7 386.79L266.05 433.33Z M370.6 433.66L379.03 443.56L502.29 395.04L489.48 386.79L371.14 433.33Z M280.91 517.08L227.84 482.23L259.26 445.49L267.48 448.97L237.01 481.31Z M356.28 517.08L409.34 482.23L377.92 445.49L369.7 448.97L400.18 481.31Z M310.38 493.94L267.61 451.16L269.13 449.66L293.2 459.24L310.38 476.42Z M326.8 493.94L369.57 451.16L368.06 449.66L343.99 459.24L326.8 476.42Z M318.59 502.15L312.51 496.05V466.65L318.59 469.17L324.68 466.65V496.05Z"/>
  </svg>
  <div class="container cv-hero-grid">
    <div class="cv-hero-copy">
      <div class="eyebrow"><span class="eyebrow-line"></span>IT INFRASTRUCTURE & SOFTWARE DEVELOPMENT</div>
      <h1><span class="cv-hero-name">Casper<br>N’drih.</span></h1>
      <p class="cv-role">Full-Stack Developer <i>·</i> IT Infrastructure</p>
      <p class="cv-intro">I build practical web and mobile software, and help keep the systems behind it running reliably. Self-taught, hands-on, and always learning.</p>
    </div>
    <div class="cv-hero-visual"><div class="cv-portrait-orbit orbit-one"></div><div class="cv-portrait-orbit orbit-two"></div><div class="cv-monogram">C<span>.</span></div><div class="cv-availability"><i></i><span><b>Open to opportunities</b><small>Software · infrastructure · support</small></span></div><div class="cv-location">PAPUA NEW GUINEA <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></div><div class="cv-stat-card"><span>8+</span><small>YEARS BUILDING<br>SOFTWARE</small></div></div>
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
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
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
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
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
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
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
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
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
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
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
            <span class="cv-book-author"><small>AUTHOR / DEVELOPER</small><b>CNdrih</b></span>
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
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript logo" loading="lazy" decoding="async"></span><span>JavaScript</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP logo" loading="lazy" decoding="async"></span><span>PHP</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo" loading="lazy" decoding="async"></span><span>Python</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="SQL / MySQL logo" loading="lazy" decoding="async"></span><span>SQL / MySQL</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java logo" loading="lazy" decoding="async"></span><span>Java</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg" alt="Kotlin logo" loading="lazy" decoding="async"></span><span>Kotlin</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg" alt="C++ logo" loading="lazy" decoding="async"></span><span>C++</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js logo" loading="lazy" decoding="async"></span><span>Node.js</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/express/express-original.svg" alt="Express logo" loading="lazy" decoding="async"></span><span>Express</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel logo" loading="lazy" decoding="async"></span><span>Laravel</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React logo" loading="lazy" decoding="async"></span><span>React</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React Native logo" loading="lazy" decoding="async"></span><span>React Native</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg" alt="Swift logo" loading="lazy" decoding="async"></span><span>Swift</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/objectivec/objectivec-plain.svg" alt="Objective-C logo" loading="lazy" decoding="async"></span><span>Objective-C</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="HTML5 logo" loading="lazy" decoding="async"></span><span>HTML5</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS3 logo" loading="lazy" decoding="async"></span><span>CSS3</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS logo" loading="lazy" decoding="async"></span><span>Tailwind CSS</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git logo" loading="lazy" decoding="async"></span><span>Git</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg" alt="Docker logo" loading="lazy" decoding="async"></span><span>Docker</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linux/linux-original.svg" alt="Linux logo" loading="lazy" decoding="async"></span><span>Linux</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/android/android-original.svg" alt="Android logo" loading="lazy" decoding="async"></span><span>Android</span></div>
        </div>
        <div class="cv-tech-set" aria-hidden="true">
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" alt="JavaScript logo" loading="lazy" decoding="async"></span><span>JavaScript</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" alt="PHP logo" loading="lazy" decoding="async"></span><span>PHP</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg" alt="Python logo" loading="lazy" decoding="async"></span><span>Python</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original.svg" alt="SQL / MySQL logo" loading="lazy" decoding="async"></span><span>SQL / MySQL</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" alt="Java logo" loading="lazy" decoding="async"></span><span>Java</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/kotlin/kotlin-original.svg" alt="Kotlin logo" loading="lazy" decoding="async"></span><span>Kotlin</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg" alt="C++ logo" loading="lazy" decoding="async"></span><span>C++</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js logo" loading="lazy" decoding="async"></span><span>Node.js</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/express/express-original.svg" alt="Express logo" loading="lazy" decoding="async"></span><span>Express</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" alt="Laravel logo" loading="lazy" decoding="async"></span><span>Laravel</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React logo" loading="lazy" decoding="async"></span><span>React</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React Native logo" loading="lazy" decoding="async"></span><span>React Native</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/swift/swift-original.svg" alt="Swift logo" loading="lazy" decoding="async"></span><span>Swift</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/objectivec/objectivec-plain.svg" alt="Objective-C logo" loading="lazy" decoding="async"></span><span>Objective-C</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" alt="HTML5 logo" loading="lazy" decoding="async"></span><span>HTML5</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg" alt="CSS3 logo" loading="lazy" decoding="async"></span><span>CSS3</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/tailwindcss/tailwindcss-original.svg" alt="Tailwind CSS logo" loading="lazy" decoding="async"></span><span>Tailwind CSS</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg" alt="Git logo" loading="lazy" decoding="async"></span><span>Git</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg" alt="Docker logo" loading="lazy" decoding="async"></span><span>Docker</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linux/linux-original.svg" alt="Linux logo" loading="lazy" decoding="async"></span><span>Linux</span></div>
          <div class="cv-tech-item"><span class="cv-tech-logo"><img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/android/android-original.svg" alt="Android logo" loading="lazy" decoding="async"></span><span>Android</span></div>
        </div>
      </div>
    
  </div>
  </div>
</section>
<section class="section cv-experience-section" id="experience"><div class="container"><div class="cv-section-top"><div><div class="section-eyebrow"><span>03</span> — WHERE I’VE WORKED</div><h2>Experience that<br><em>keeps me learning.</em></h2></div><p>Software, people, and the systems that connect them.</p></div><div class="cv-timeline"><article class="cv-job"><i class="cv-job-step" aria-hidden="true">01</i><div class="cv-job-main"><div class="cv-job-date"><span>FEB 2025 — NOV 2026</span></div><div class="cv-job-heading"><div><h3>Software Developer</h3><p class="cv-job-company"><img class="cv-company-logo cv-company-logo-svs" src="{{ asset('images/companies/svs.svg') }}" alt="" aria-hidden="true" width="40" height="32" loading="lazy"><span class="cv-company-label">Super Value Store <small>(SVS)</small></span></p></div><span class="cv-job-type">FULL-TIME</span></div><p class="cv-job-copy">Designed, developed, tested, and maintained software applications and systems supporting business operations. Worked on efficient code, technical troubleshooting, database integration, and communication between software and hardware systems.</p><div class="cv-job-tags"><span>Software development</span><span>Databases</span><span>Systems integration</span></div></div></article><article class="cv-job"><i class="cv-job-step" aria-hidden="true">02</i><div class="cv-job-main"><div class="cv-job-date"><span>MAY 2021 — JUL 2022</span></div><div class="cv-job-heading"><div><h3>IT Support Officer</h3><p class="cv-job-company"><img class="cv-company-logo cv-company-logo-jti" src="{{ asset('images/companies/jti.svg') }}" alt="" aria-hidden="true" width="40" height="32" loading="lazy"><span class="cv-company-label">Jim Tapako Investment <small>(JTI)</small></span></p></div><span class="cv-job-type">CONTRACT · SHORT-TERM</span></div><p class="cv-job-copy">Troubleshot hardware and software issues, configured and maintained network systems, assisted with IT infrastructure setup, and supported employees to help keep day-to-day operations running smoothly.</p><div class="cv-job-tags"><span>IT support</span><span>Networking</span><span>Infrastructure</span></div></div></article></div></div></section>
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
<section class="section cv-education-section" id="education"><div class="container cv-education-grid"><div><div class="section-eyebrow"><span>06</span> — EDUCATION &amp; LEARNING</div><h2>Learning, one<br><em>step at a time.</em></h2><p class="section-lede">A practical learning path shaped by coursework, persistence, and hands-on work.</p><div class="cv-education-note"><span>STUDY NOTE</span><p>I completed the first two semesters of a two-year Architectural Drafting program. Financial hardship prevented me from continuing into the remaining semesters.</p></div></div><div class="cv-education-list"><article><span>2023 — 2025</span><div><h3>Advanced Professional Diploma — IT</h3><p>Datec Learning Centre, UOT · Lae</p></div><i>01</i></article><article><span>2019 — 2020</span><div><h3>Architectural Drafting</h3><p>Semesters 1 &amp; 2 transcripts · National Polytechnic Institute, Lae</p></div><i>02</i></article><article><span>2018</span><div><h3>DODL — Upgrade Transcript</h3><p>National Polytechnic Institute, Lae</p></div><i>03</i></article><article><span>2016 — 2017</span><div><h3>Grade 12 Certificate</h3><p>Bugandi Secondary School, Lae</p></div><i>04</i></article><article><span>2014 — 2015</span><div><h3>Grade 10 Certificate</h3><p>Emmanuel Lutheran School, Lae</p></div><i>05</i></article></div></div></section>
<section class="closing-cta cv-contact-section" id="contact"><div class="container cta-inner"><div class="cta-sun"><i class="ri-sparkling-2-line" aria-hidden="true"></i></div><div class="section-eyebrow"><span>07</span> — LET’S TALK</div><h2>Have a good problem<br>for me to <em>work on?</em></h2><p>I’m open to conversations about software development, infrastructure, and IT support opportunities.</p><div class="cv-contact-actions"><a href="https://wa.me/81939152" target="_blank" rel="noopener" class="button button-light button-large cv-contact-primary">Get in touch <span>↗</span></a><a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="cta-secondary cv-contact-download">Download CV <span>↓</span></a></div><span class="cta-side-note">CASPER<br>N’DRIH</span></div><div class="cta-bottom-art"><i></i><i></i><i></i><i></i><i></i></div></section>
@endsection
