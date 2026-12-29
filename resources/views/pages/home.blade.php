@extends('layouts.app')

@section('content')
    <!-- Announcement Banner -->
    <div class="bg-gray-800 border-b border-gray-800 py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center text-xs text-gray-300">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></span>
                    Cursor Cloud Agents are now in Graphite. Create, review, and ship without leaving your PR.
                </span>
                <a href="#" class="ml-4 text-purple-400 hover:text-purple-300 underline">Read more</a>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-5xl lg:text-6xl font-bold text-white tracking-tight leading-tight mb-6">
                    The next generation<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-blue-500">of code review.</span>
                </h1>
                <p class="text-lg lg:text-xl text-gray-300 mb-8 max-w-xl mx-auto leading-relaxed">
                    Graphite is the AI code review platform where teams ship higher quality code, faster.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#" class="bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors flex items-center justify-center gap-2 whitespace-nowrap">
                        Get started for free
                    </a>
                    <a href="#" class="bg-gray-800 text-white px-6 py-3 text-sm font-medium rounded-lg border border-gray-700 hover:bg-gray-700 transition-colors flex items-center justify-center gap-2 whitespace-nowrap">
                        Request a demo
                    </a>
                </div>
                <p class="mt-6 text-sm text-gray-400">
                    Free for your first 30 days. No credit card required. Synced with your GitHub account.
                </p>
            </div>

            <!-- Customer logos -->
            <div class="mt-16">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-6 text-center">
                    Trusted by leading engineering teams at
                </p>
                <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-50 grayscale">
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                    <div class="h-8 flex items-center">Neon</div>
                </div>
            </div>
        </div>

        <!-- Feature video preview -->
        <div class="absolute inset-0 -z-10 pointer-events-none">
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-gray-900 via-gray-900 to-gray-900/50"></div>
        </div>
    </section>

    <!-- Features Grid -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-4 mb-16">
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">Stacked PRs</a>
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">PR page</a>
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">AI code review</a>
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">Chat</a>
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">Merge queue</a>
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">PR inbox</a>
                <a href="#" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">Dev metrics</a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Semgrep × Graphite', 'subtitle' => 'How stacked PRs help Semgrep engineers move faster', 'url' => route('customer.show', ['slug' => 'semgrep'])],
                    ['title' => 'Shopify × Graphite', 'subtitle' => 'How Shopify scaled their developer productivity with stacking', 'url' => route('customer.show', ['slug' => 'shopify'])],
                    ['title' => 'Ramp × Graphite', 'subtitle' => 'See how Ramp ships code 3x faster with Graphite', 'url' => route('customer.show', ['slug' => 'ramp'])],
                    ['title' => 'Asana × Graphite', 'subtitle' => 'Stacking PRs with Graphite helped engineers at Asana save 7 hours per week', 'url' => route('customer.show', ['slug' => 'asana'])],
                    ['title' => 'Tecton × Graphite', 'subtitle' => 'How Graphite became the code review tool of choice for engineers at Tecton', 'url' => route('customer.show', ['slug' => 'tecton'])],
                ] as $case)
                    <a href="{{ $case['url'] }}" class="block bg-gray-800 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors group">
                        <h3 class="text-lg font-bold text-white mb-2 group-hover:text-purple-400 transition-colors">{{ $case['title'] }}</h3>
                        <p class="text-sm text-gray-400">{{ $case['subtitle'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- AI Chat Section -->
    <section class="py-20 border-y border-gray-800 bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-6">The AI reviewer you can collaborate with</h2>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        With Graphite Chat, get instant context on code changes, fix CI failures, and improve your PRs instantly right from your PR page, so you stay in flow.
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full bg-gray-700 border-2 border-gray-900"></div>
                            <div class="w-10 h-10 rounded-full bg-gray-700 border-2 border-gray-900"></div>
                            <div class="w-10 h-10 rounded-full bg-gray-700 border-2 border-gray-900"></div>
                            <div class="w-10 h-10 rounded-full bg-gray-700 border-2 border-gray-900"></div>
                        </div>
                        <span class="text-sm text-gray-400">Graphite Chat</span>
                    </div>
                    <a href="#" class="mt-6 inline-block bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Learn more</a>
                </div>
                <div class="relative">
                    <div class="aspect-video bg-gray-800 rounded-xl overflow-hidden border border-gray-800">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-full h-full flex items-center justify-center p-8">
                                <div class="relative">
                                    <div class="absolute inset-0 bg-black/40"></div>
                                    <div class="relative z-10 flex items-center gap-2 bg-gray-900/80 backdrop-blur px-4 py-2 rounded-full border border-gray-700">
                                        <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                                        <span class="text-sm text-white">Recording</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature sections -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @foreach([
                [
                    'title' => 'Review faster, ship sooner',
                    'subtitle' => 'Get high signal AI reviews on every PR to catch critical bugs and get suggested fixes, pre-merge.',
                    'label' => 'AI code reviews',
                    'url' => route('features') . '#ai'
                ],
                [
                    'title' => 'Merge without conflicts or delays',
                    'subtitle' => 'Our stack-aware merge queue lands PRs in order and keeps branches green, helping you gain momentum.',
                    'label' => 'Merge queue',
                    'url' => route('features') . '#merge-queue'
                ],
                [
                    'title' => 'Stay unblocked with stacked PRs',
                    'subtitle' => 'Break larger PRs into smaller, sequenced changes to accelerate reviews and keep your team moving without waiting on feedback.',
                    'label' => 'Stacking',
                    'url' => route('features') . '#stacking'
                ],
                [
                    'title' => 'Fast, focused reviews in a modern PR page',
                    'subtitle' => 'A new PR page that highlights your changes, history, and comments, so you can review efficiently, catch what matters, and take action without missing a beat.',
                    'label' => 'PR page',
                    'url' => route('features') . '#inbox'
                ],
            ] as $feature)
                <div class="flex flex-col lg:flex-row lg:items-start gap-12 mb-16 border-b border-gray-800 pb-12 last:border-0 last:pb-0">
                    <div class="lg:w-1/3">
                        <div class="w-full h-48 bg-gray-800 rounded-xl mb-6 overflow-hidden">
                            <div class="w-full h-full flex items-center justify-center text-gray-500 text-sm">
                                {{ $feature['label'] }}
                            </div>
                        </div>
                    </div>
                    <div class="lg:w-2/3">
                        <h3 class="text-2xl font-bold text-white mb-4">{{ $feature['title'] }}</h3>
                        <p class="text-gray-300 mb-6 leading-relaxed">{{ $feature['subtitle'] }}</p>
                        <a href="{{ $feature['url'] }}" class="text-sm font-medium text-purple-400 hover:text-purple-300 underline transition-colors">Learn more</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Everything you need section -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-white mb-4">Everything you need to ship faster</h2>
                <p class="text-gray-300">One end-to-end tool to simplify and accelerate your workflow</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    [
                        'title' => 'Never wait on review again',
                        'subtitle' => 'Keep shipping while other changes are under review with stacking. Graphite’s CLI and VS Code extension make it effortless to create and manage stacks, so you can stay unblocked.',
                        'links' => [
                            ['text' => 'Start stacking', 'url' => '#', 'primary' => true],
                            ['text' => 'Read more about our CLI', 'url' => route('features') . '#cli'],
                        ],
                        'image' => 'Graphite CLI',
                    ],
                    [
                        'title' => 'A review experience built for teams',
                        'subtitle' => 'One unified inbox and review workflow for your team’s PRs.',
                        'links' => [
                            ['text' => 'Learn more', 'url' => route('features') . '#inbox'],
                        ],
                        'image' => 'Graphite PR inbox',
                    ],
                    [
                        'title' => "Don't miss a beat",
                        'subtitle' => 'Actionable Slack notifications that meet you where you are.',
                        'links' => [
                            ['text' => 'Read the docs', 'url' => '#'],
                        ],
                        'image' => 'Graphite notifications',
                    ],
                    [
                        'title' => 'Smarter CI',
                        'subtitle' => 'Stacking-integrated CI that only runs when you need it.',
                        'links' => [
                            ['text' => 'Read about CI Optimizations', 'url' => '#'],
                        ],
                        'image' => 'Graphite CI Optimizer',
                    ],
                ] as $item)
                    <div class="bg-gray-800 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors">
                        <h4 class="text-lg font-bold text-white mb-3">{{ $item['title'] }}</h4>
                        <p class="text-gray-400 text-sm mb-6">{{ $item['subtitle'] }}</p>
                        @foreach($item['links'] as $link)
                            <a href="{{ $link['url'] }}" class="{{ ($link['primary'] ?? false) ? 'bg-white text-gray-900' : 'text-purple-400' }} px-4 py-2 text-sm font-medium rounded-lg {{ ($link['primary'] ?? false) ? 'hover:bg-gray-100' : 'underline' }} transition-colors inline-block mb-2">
                                {{ $link['text'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Chat feature -->
    <section class="py-20 border-y border-gray-800 bg-gray-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-6">The collaborative AI reviewer built into your PR page</h2>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Resolve CI failures, apply suggested fixes, and commit your changes — all in one conversation.
                    </p>
                    <a href="#" class="bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Start chatting</a>
                </div>
                <div class="relative">
                    <div class="aspect-video bg-gray-800 rounded-xl overflow-hidden border border-gray-800">
                        <div class="w-full h-full flex items-center justify-center text-gray-500 text-sm">
                            Chat feature interface
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Developer infrastructure -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-white mb-4">Developer infrastructure built for your team</h2>
                <p class="text-gray-300">Graphite works seamlessly with the technologies you already use</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-gray-800 border border-gray-800 rounded-xl p-6">
                    <h4 class="text-lg font-bold text-white mb-3">Where change happens</h4>
                    <p class="text-gray-400 text-sm mb-4">
                        Organizations that adopt Graphite ship more code with smaller PRs and faster review cycles.
                    </p>
                </div>
                <div class="bg-gray-800 border border-gray-800 rounded-xl p-6">
                    <h4 class="text-lg font-bold text-white mb-3">Synced with GitHub</h4>
                    <p class="text-gray-400 text-sm mb-4">
                        GitHub sync and deep integration means your team is always on the same page.
                    </p>
                </div>
                <div class="bg-gray-800 border border-gray-800 rounded-xl p-6">
                    <h4 class="text-lg font-bold text-white mb-3">Built on top of Git</h4>
                    <p class="text-gray-400 text-sm mb-4">
                        Graphite is integrated with all your git scripts, aliases, and workflows.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 bg-gray-900 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Built for the world’s fastest engineering teams, now available for everyone.</h2>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#" class="bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Request a demo</a>
                <a href="#" class="bg-gray-800 text-white px-6 py-3 text-sm font-medium rounded-lg border border-gray-700 hover:bg-gray-700 transition-colors">Start free trial</a>
            </div>
        </div>
    </section>
@endsection
