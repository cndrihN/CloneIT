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
    @stack('styles')
    @stack('importmaps')
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="cloneit cv-site">
    <header class="bg-white font-sans text-zinc-900">
        <div class="mx-auto flex h-[56px] w-full max-w-[1180px] items-center justify-start gap-4 px-5 sm:px-8">
            <a class="cv-header-brand inline-flex shrink-0 items-center gap-2" href="#top" aria-label="CNdrih CV home">
                <span class="cv-header-brand-name text-[20px] font-medium tracking-tight">CNdrih</span>
                <span class="cv-header-brand-cv text-[20px] font-semibold tracking-tight">CV</span>
            </a>

            <div class="cv-toolbar-social" role="group" aria-label="Social profiles">
                <a class="cv-toolbar-social-link" href="https://wa.me/81939152" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"><i class="ri-whatsapp-line" aria-hidden="true"></i></a>
                <a class="cv-toolbar-social-link" href="https://www.linkedin.com/in/c-ndrih" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn"><i class="ri-linkedin-box-line" aria-hidden="true"></i></a>
                <a class="cv-toolbar-social-link" href="https://github.com/casndrih" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub"><i class="ri-github-line" aria-hidden="true"></i></a>
                <a class="cv-toolbar-social-link" href="https://x.com/cndrih5" target="_blank" rel="noopener" aria-label="X" title="X"><i class="ri-twitter-x-line" aria-hidden="true"></i></a>
            </div>

            <nav class="cv-toolbar-tabs" aria-label="CV section tabs">
                <a href="#skills">Skills</a>
                <a href="#experience">Experience</a>
                <a href="#education">Education</a>
                <a href="#about">About</a>
            </nav>
        </div>
    </header>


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
                        <span class="text-[20px] font-medium tracking-tight">CNdrih <span class="font-semibold">CV</span></span>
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
                    <h2 class="mb-1 text-xs font-bold tracking-wide text-white">CONNECT</h2>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://wa.me/81939152" target="_blank" rel="noopener"><i class="ri-whatsapp-line" aria-hidden="true"></i>WhatsApp</a>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://www.linkedin.com/in/c-ndrih" target="_blank" rel="noopener"><i class="ri-linkedin-box-line" aria-hidden="true"></i>LinkedIn</a>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://github.com/casndrih" target="_blank" rel="noopener"><i class="ri-github-line" aria-hidden="true"></i>GitHub</a>
                    <a class="cv-footer-social-link inline-flex items-center gap-2 transition-colors" href="https://x.com/cndrih5" target="_blank" rel="noopener"><i class="ri-twitter-x-line" aria-hidden="true"></i>X</a>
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
