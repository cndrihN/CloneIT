<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#000000">
    <title>{{ $pageTitle ?? 'Casper N’drih | CV & Portfolio' }}</title>
    <meta name="description" content="{{ $pageDescription ?? 'Casper N’drih — Full-stack developer and IT infrastructure professional in Papua New Guinea.' }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cloneit-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet">
    @stack('styles')
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="cloneit cv-site">
    <div class="announcement cv-announcement">
        <span class="announce-dot"></span>
        <span>Casper N’drih <i>·</i> Full-Stack Developer &amp; IT Infrastructure</span>
        <a href="#contact">Available for opportunities <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a>
    </div>
    <header class="site-header cv-header">
        <a class="brand" href="#top" aria-label="Casper N’drih home"><span class="brand-symbol" aria-hidden="true"><i></i><i></i><i></i></span><span>CN<span class="brand-ink">’drih</span></span></a>
        <div class="mobile-account"><a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener">CV PDF</a><a class="mobile-signup" href="#contact">Hire me</a></div>
        <button class="menu-toggle" aria-label="Menu" aria-expanded="false" onclick="document.body.classList.toggle('menu-open');this.setAttribute('aria-expanded',document.body.classList.contains('menu-open'))"><span></span><span></span><span></span></button>
        <nav class="main-nav cv-nav" aria-label="CV sections">
            <div class="mobile-nav-head"><span class="mobile-nav-title">Explore CV</span><button class="mobile-nav-close" type="button" aria-label="Close navigation" onclick="document.body.classList.remove('menu-open');document.querySelector('.menu-toggle').setAttribute('aria-expanded','false')">×</button></div>
            <a href="#top">Home</a><a href="#about">About</a><a href="#skills">Skills</a><a href="#experience">Experience</a><a href="#projects">Projects</a><a href="#education">Education</a>
            <div class="nav-right"><a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="nav-login">Download CV</a><a href="#contact" class="button button-dark nav-cta">Hire me</a></div>
        </nav>
    </header>
    <main>@yield('content')</main>
    <footer class="site-footer cv-footer">
        <div class="footer-links">
            <div class="footer-brand-top"><a class="brand footer-mark" href="#top" aria-label="Back to top"><span class="brand-symbol" aria-hidden="true"><i></i><i></i><i></i></span><span>CN<span class="brand-ink">’drih</span></span></a><p>Full-stack development.<br>Infrastructure that works.</p><a class="footer-status" href="#contact"><i class="status-dot"></i> Open to opportunities <i class="ri-arrow-right-up-line cv-link-icon" aria-hidden="true"></i></a></div>
            <div class="footer-col"><h4>EXPLORE</h4><a href="#about">About me</a><a href="#skills">Skills</a><a href="#experience">Experience</a><a href="#education">Education</a></div>
            <div class="footer-col"><h4>SELECTED WORK</h4><a href="#projects">ANERP</a><a href="#projects">Bira Consultants</a><a href="#projects">Grogreen</a><a href="#projects">MyGuide</a><a href="#android">Android apps</a></div>
            <div class="footer-col"><h4>CONNECT</h4><a href="https://wa.me/81939152" target="_blank" rel="noopener">WhatsApp <i class="ri-whatsapp-line cv-link-icon" aria-hidden="true"></i></a><a href="https://www.linkedin.com/in/c-ndrih" target="_blank" rel="noopener">LinkedIn <i class="ri-linkedin-box-line cv-link-icon" aria-hidden="true"></i></a><a href="https://github.com/casndrih" target="_blank" rel="noopener">GitHub <i class="ri-github-line cv-link-icon" aria-hidden="true"></i></a><a href="https://x.com/cndrih5" target="_blank" rel="noopener">X <i class="ri-twitter-x-line cv-link-icon" aria-hidden="true"></i></a><a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener">Download CV <i class="ri-download-line cv-link-icon" aria-hidden="true"></i></a></div>
        </div>
        <div class="footer-bottom"><span class="footer-legal">© {{ date('Y') }} Casper N’drih · Papua New Guinea</span><a href="#top" class="footer-back-top">Back to top <i class="ri-arrow-up-line cv-link-icon" aria-hidden="true"></i></a></div>
    </footer>
    @stack('scripts')
</body>
</html>
