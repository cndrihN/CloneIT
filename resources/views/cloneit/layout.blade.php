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
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="cloneit cv-site">
    <div class="bg-black font-sans text-white">
        <div class="mx-auto flex min-h-9 w-full max-w-[1180px] items-center gap-2 px-5 text-[11px] sm:px-8">
            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-400" aria-hidden="true"></span>
            <span class="min-w-0 truncate text-zinc-300">Casper N’drih <span class="px-1 text-zinc-600">·</span> Full-Stack Developer &amp; IT Infrastructure</span>
            <a href="#contact" class="ml-auto hidden shrink-0 items-center gap-1 !text-zinc-200 transition-colors hover:!text-white sm:inline-flex">
                Available for opportunities <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
            </a>
        </div>
    </div>

    <header class="bg-black font-sans text-white">
        <div class="mx-auto flex h-[76px] w-full max-w-[1180px] items-center justify-between gap-5 px-5 sm:px-8">
            <a class="inline-flex shrink-0 items-center gap-3 !text-white" href="#top" aria-label="Casper N’drih home">
                <span class="flex h-6 w-6 items-end gap-[3px]" aria-hidden="true">
                    <span class="block h-3 w-[5px] rounded-full bg-white"></span>
                    <span class="block h-6 w-[5px] rounded-full bg-white"></span>
                    <span class="block h-4 w-[5px] rounded-full bg-white"></span>
                </span>
                <span class="text-[20px] font-medium tracking-tight">CN<span class="text-zinc-400">’drih</span></span>
            </a>

            <nav class="hidden items-center gap-5 lg:flex xl:gap-7" aria-label="CV sections">
                <a class="!text-zinc-300 transition-colors hover:!text-white" href="#top">Home</a>
                <a class="!text-zinc-300 transition-colors hover:!text-white" href="#about">About</a>
                <a class="!text-zinc-300 transition-colors hover:!text-white" href="#skills">Skills</a>
                <a class="!text-zinc-300 transition-colors hover:!text-white" href="#experience">Experience</a>
                <a class="!text-zinc-300 transition-colors hover:!text-white" href="#projects">Projects</a>
                <a class="!text-zinc-300 transition-colors hover:!text-white" href="#education">Education</a>
                <div class="ml-3 flex items-center gap-5">
                    <a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="whitespace-nowrap !text-zinc-300 transition-colors hover:!text-white">Download CV</a>
                    <a href="#contact" class="inline-flex items-center justify-center rounded-full bg-white px-5 py-2.5 text-sm font-medium !text-black transition-colors hover:bg-zinc-200">Hire me <i class="ri-arrow-right-up-line ml-2" aria-hidden="true"></i></a>
                </div>
            </nav>

            <button id="cv-mobile-menu-button" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-zinc-900 !text-white lg:hidden" aria-label="Toggle navigation" aria-controls="cv-mobile-nav" aria-expanded="false" onclick="const menu=document.getElementById('cv-mobile-nav');const expanded=this.getAttribute('aria-expanded')==='true';menu.classList.toggle('hidden',expanded);this.setAttribute('aria-expanded',String(!expanded));">
                <i class="ri-menu-3-line text-xl" aria-hidden="true"></i>
            </button>
        </div>

        <nav id="cv-mobile-nav" class="hidden bg-black px-5 pb-6 pt-2 lg:hidden" aria-label="Mobile CV sections">
            <div class="mx-auto flex w-full max-w-[1180px] flex-col gap-1 sm:px-3">
                <a class="py-2.5 !text-zinc-200" href="#top" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">Home</a>
                <a class="py-2.5 !text-zinc-200" href="#about" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">About</a>
                <a class="py-2.5 !text-zinc-200" href="#skills" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">Skills</a>
                <a class="py-2.5 !text-zinc-200" href="#experience" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">Experience</a>
                <a class="py-2.5 !text-zinc-200" href="#projects" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">Projects</a>
                <a class="py-2.5 !text-zinc-200" href="#education" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">Education</a>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <a href="https://casper-cv.vercel.app/view-cv" target="_blank" rel="noopener" class="rounded-full bg-zinc-900 px-5 py-3 !text-zinc-100">Download CV</a>
                    <a href="#contact" class="rounded-full bg-white px-5 py-3 font-medium !text-black" onclick="document.getElementById('cv-mobile-nav').classList.add('hidden');document.getElementById('cv-mobile-menu-button').setAttribute('aria-expanded','false')">Hire me <i class="ri-arrow-right-up-line ml-1" aria-hidden="true"></i></a>
                </div>
            </div>
        </nav>
    </header>

    <main>@yield('content')</main>

    <footer class="bg-black font-sans text-white">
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
                    <h2 class="mb-1 text-xs font-medium tracking-wide text-white">EXPLORE</h2>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#about">About me</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#skills">Skills</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#experience">Experience</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#education">Education</a>
                </div>

                <div class="flex flex-col items-start gap-4">
                    <h2 class="mb-1 text-xs font-medium tracking-wide text-white">PROJECTS</h2>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">ANERP</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">Bira Consultants</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">Grogreen</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#projects">MyGuide</a>
                    <a class="!text-zinc-400 transition-colors hover:!text-white" href="#android">Android apps</a>
                </div>

                <div class="col-span-2 flex flex-col items-start gap-4 lg:col-span-1">
                    <h2 class="mb-1 text-xs font-medium tracking-wide text-white">CONNECT</h2>
                    <a class="inline-flex items-center gap-2 !text-zinc-400 transition-colors hover:!text-white" href="https://wa.me/81939152" target="_blank" rel="noopener"><i class="ri-whatsapp-line" aria-hidden="true"></i>WhatsApp</a>
                    <a class="inline-flex items-center gap-2 !text-zinc-400 transition-colors hover:!text-white" href="https://www.linkedin.com/in/c-ndrih" target="_blank" rel="noopener"><i class="ri-linkedin-box-line" aria-hidden="true"></i>LinkedIn</a>
                    <a class="inline-flex items-center gap-2 !text-zinc-400 transition-colors hover:!text-white" href="https://github.com/casndrih" target="_blank" rel="noopener"><i class="ri-github-line" aria-hidden="true"></i>GitHub</a>
                    <a class="inline-flex items-center gap-2 !text-zinc-400 transition-colors hover:!text-white" href="https://x.com/cndrih5" target="_blank" rel="noopener"><i class="ri-twitter-x-line" aria-hidden="true"></i>X</a>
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
