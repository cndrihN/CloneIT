<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#f8faf8" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#1a1c20" media="(prefers-color-scheme: dark)">
    <title>{{ $pageTitle ?? 'Casper N’drih | CV & Portfolio' }}</title>
    <meta name="description" content="{{ $pageDescription ?? 'Casper N’drih — Full-stack developer and IT infrastructure professional in Papua New Guinea.' }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/cloneit-mark.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="cloneit cv-site">
    <header class="bg-white font-sans text-zinc-900">
        <div class="mx-auto flex h-[56px] w-full max-w-[1180px] items-center justify-start gap-4 px-5 sm:px-8">
            <button id="cv-mobile-menu-button" type="button" class="cv-nav-trigger" aria-label="Open navigation drawer" aria-controls="cv-mobile-nav" aria-expanded="false">
                <svg class="cv-menu-icon cv-menu-icon-bars" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="#e3e3e3" aria-hidden="true"><path d="M3,18V16H21v2H3Zm0-5V11H21v2H3ZM3,8V6H21V8H3Z"/></svg>
                <svg class="cv-menu-icon cv-menu-icon-close" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="24px" width="24px" fill="none" aria-hidden="true"><path d="M5 5L19 19M19 5L5 19" stroke="#e3e3e3" stroke-width="2" stroke-linecap="round"/></svg>
            </button>

            <a class="cv-header-brand inline-flex shrink-0 items-center gap-2" href="#top" aria-label="CN'drih CV home">
                <span class="cv-header-brand-name text-[20px] font-medium tracking-tight">CN'drih</span>
                <span class="cv-header-brand-cv text-[20px] font-semibold tracking-tight">CV</span>
            </a>
        </div>
    </header>

    <nav id="cv-mobile-nav" class="cv-nav-drawer" aria-label="Site navigation" aria-hidden="true">
        <div class="cv-nav-drawer-panel" role="dialog" aria-modal="true" aria-labelledby="cv-nav-drawer-title">
            <div class="cv-nav-drawer-header">
                <div>
                    <span class="cv-nav-drawer-kicker">CNDRIH / MENU</span>
                    <h2 id="cv-nav-drawer-title">Navigation</h2>
                </div>
                <button id="cv-nav-drawer-close" type="button" class="cv-nav-drawer-close" aria-label="Close navigation drawer">
                    <i class="ri-close-line" aria-hidden="true"></i>
                </button>
            </div>

            <div class="cv-nav-drawer-links">
                <a class="cv-nav-drawer-link" href="#top"><span class="cv-nav-drawer-index">01</span><span class="cv-nav-drawer-label">Home</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                <a class="cv-nav-drawer-link" href="#about"><span class="cv-nav-drawer-index">02</span><span class="cv-nav-drawer-label">About</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                <a class="cv-nav-drawer-link" href="#skills"><span class="cv-nav-drawer-index">03</span><span class="cv-nav-drawer-label">Skills</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                <a class="cv-nav-drawer-link" href="#experience"><span class="cv-nav-drawer-index">04</span><span class="cv-nav-drawer-label">Experience</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                <a class="cv-nav-drawer-link" href="#projects"><span class="cv-nav-drawer-index">05</span><span class="cv-nav-drawer-label">Projects</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                <a class="cv-nav-drawer-link" href="#education"><span class="cv-nav-drawer-index">06</span><span class="cv-nav-drawer-label">Education</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
                <a class="cv-nav-drawer-link" href="#contact"><span class="cv-nav-drawer-index">07</span><span class="cv-nav-drawer-label">Contact</span><i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
            </div>

            <div class="cv-nav-drawer-actions">
                <a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="cv-nav-drawer-download"><i class="ri-download-line" aria-hidden="true"></i><span>Download CV</span></a>
                <a href="#contact" class="cv-hire-button cv-nav-drawer-hire">Hire me <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="bg-[#edf1eb] font-sans text-zinc-900">
        <div class="mx-auto w-full max-w-[1180px] px-5 pb-7 pt-14 sm:px-8 sm:pt-16 lg:pt-20">
            <div class="grid grid-cols-2 gap-x-8 gap-y-11 md:grid-cols-2 lg:grid-cols-[1.45fr_0.8fr_1.15fr_0.9fr] lg:gap-x-12">
                <div class="col-span-2 flex flex-col items-start lg:col-span-1">
                    <a class="inline-flex items-center gap-3 !text-white" href="#top" aria-label="Back to top">
                        <span class="flex h-6 w-6 items-end gap-[3px]" aria-hidden="true">
                            <span class="block h-3 w-[5px] rounded-full bg-white"></span>
                            <span class="block h-6 w-[5px] rounded-full bg-white"></span>
                            <span class="block h-4 w-[5px] rounded-full bg-white"></span>
                        </span>
                        <span class="text-[20px] font-medium tracking-tight">CN<span class="text-zinc-400">’drih</span></span>
                    </a>
                    <p class="mt-5 max-w-xs text-sm leading-7 text-zinc-400">Full-stack development.<br>Infrastructure that works.</p>
                    <a class="mt-6 inline-flex items-center gap-2 !text-zinc-300 transition-colors hover:!text-white" href="#contact">
                        <span class="h-2 w-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                        <span class="text-sm">Open to opportunities</span>
                        <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
                    </a>
                </div>

                <div class="flex flex-col items-start gap-4">
                    <h2 class="mb-1 text-xs font-bold tracking-wide text-white">EXPLORE</h2>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#about">About me</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#skills">Skills</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#experience">Experience</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#education">Education</a>
                </div>

                <div class="flex flex-col items-start gap-4">
                    <h2 class="mb-1 text-xs font-bold tracking-wide text-white">PROJECTS</h2>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">ANERP</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">CNAI</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">Bira Consultants</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">Grogreen</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">MyGuide</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#android">Android apps</a>
                </div>

                <div class="col-span-2 flex flex-col items-start gap-4 lg:col-span-1">
                    <h2 class="mb-1 text-xs font-bold tracking-wide text-white">CONNECT</h2>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://wa.me/81939152" target="_blank" rel="noopener"><i class="ri-whatsapp-line" aria-hidden="true"></i>WhatsApp</a>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://www.linkedin.com/in/c-ndrih" target="_blank" rel="noopener"><i class="ri-linkedin-box-line" aria-hidden="true"></i>LinkedIn</a>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://github.com/casndrih" target="_blank" rel="noopener"><i class="ri-github-line" aria-hidden="true"></i>GitHub</a>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://x.com/cndrih5" target="_blank" rel="noopener"><i class="ri-twitter-x-line" aria-hidden="true"></i>X</a>
                    <a class="inline-flex items-center gap-2 !text-zinc-400 transition-colors hover:!text-white" href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener"><i class="ri-download-line" aria-hidden="true"></i>Download CV</a>
                </div>
            </div>

            <div class="mt-14 flex flex-col gap-4 text-xs text-zinc-500 sm:flex-row sm:items-center sm:justify-between">
                <span>© {{ date('Y') }} Casper N’drih · Papua New Guinea</span>
                <a href="#top" class="inline-flex items-center gap-2 !text-zinc-300 transition-colors hover:!text-white">Back to top <i class="ri-arrow-up-line" aria-hidden="true"></i></a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
