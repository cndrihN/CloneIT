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

    <!-- Hero -->
    <section class="py-20 lg:py-32 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h1 class="text-4xl lg:text-5xl font-bold text-white mb-6">The new standard for developer infrastructure</h1>
                <p class="text-lg text-gray-300">Streamline Git commands and seamlessly stack pull requests from your terminal.</p>
            </div>

            <!-- Feature categories -->
            <div class="flex flex-wrap justify-center gap-2 mb-16">
                <a href="#cli" class="px-4 py-2 rounded-full bg-gray-800 border border-gray-700 text-sm text-purple-400 hover:bg-gray-700 transition-colors">CLI</a>
                <a href="#inbox" class="px-4 py-2 rounded-full bg-gray-800 border border-gray-700 text-sm text-gray-300 hover:text-white transition-colors">Pull request inbox</a>
                <a href="#ai" class="px-4 py-2 rounded-full bg-gray-800 border border-gray-700 text-sm text-gray-300 hover:text-white transition-colors">Graphite Chat</a>
                <a href="#merge-queue" class="px-4 py-2 rounded-full bg-gray-800 border border-gray-700 text-sm text-gray-300 hover:text-white transition-colors">Merge Queue</a>
                <a href="#insights" class="px-4 py-2 rounded-full bg-gray-800 border border-gray-700 text-sm text-gray-300 hover:text-white transition-colors">Insights and reports</a>
            </div>

            <!-- Feature grid -->
            <div class="grid md:grid-cols-3 gap-6 mb-20">
                @php
                    $featureGrid = [
                        ['id' => 'cli', 'title' => 'Graphite CLI', 'desc' => 'Streamline Git commands and seamlessly stack pull requests from your terminal.', 'link' => '#cli'],
                        ['id' => 'inbox', 'title' => 'Pull request inbox', 'desc' => 'Stay on top of every PR and review request in one unified inbox.', 'link' => '#inbox'],
                        ['id' => 'ai', 'title' => 'Graphite Chat', 'desc' => 'Get immediate, actionable feedback on every pull request with Graphite Chat.', 'link' => '#ai'],
                        ['id' => 'merge-queue', 'title' => 'Merge Queue', 'desc' => 'Eliminate merge conflicts and keep your main branch green whether you are a team of 10 or 10000.', 'link' => '#merge-queue'],
                        ['id' => 'insights', 'title' => 'Insights and reports', 'desc' => 'Accelerate your team with powerful real-time developer metrics.', 'link' => '#insights'],
                    ];
                @endphp
                @foreach($featureGrid as $feature)
                    <div class="bg-gray-800 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors">
                        <h3 class="text-lg font-bold text-white mb-3">{{ $feature['title'] }}</h3>
                        <p class="text-gray-400 text-sm mb-4">{{ $feature['desc'] }}</p>
                        <a href="{{ $feature['link'] }}" class="text-sm font-medium text-purple-400 hover:text-purple-300 underline transition-colors">See more</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Detailed feature sections -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- CLI -->
            <div id="cli" class="mb-24 border-b border-gray-800 pb-12 last:border-0 last:pb-0">
                <div class="grid lg:grid-cols-2 gap-12 items-start">
                    <div class="lg:order-2">
                        <h2 class="text-3xl font-bold text-white mb-4">The Graphite CLI</h2>
                        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                            A faster, more intuitive Git interface, designed to make stacking effortless
                        </p>

                        <div class="space-y-6">
                            @php
                                $cliSteps = [
                                    ['title' => 'Start a stack', 'desc' => 'Create the first branch in your stack with gt create.'],
                                    ['title' => 'Keep stacking', 'desc' => 'Run gt create again to stack another branch on top of your previous changes without waiting for them to merge into main.'],
                                    ['title' => 'Visualize your stack', 'desc' => "Get a bird's eye view of your stack with gt log."],
                                    ['title' => 'Publish your stack', 'desc' => 'Create or update PRs for every branch in your stack with gt submit.'],
                                    ['title' => 'Respond to feedback', 'desc' => 'Update changes across your stack with gt modify. Graphite handles all of the recursive rebasing for you.'],
                                    ['title' => 'Ship, sync, repeat', 'desc' => 'Automatically sync your local stack with remote changes and clean up stale branches with gt sync.'],
                                ];
                            @endphp
                            @foreach($cliSteps as $step)
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-sm font-bold text-white flex-shrink-0"></div>
                                    <div>
                                        <h4 class="text-white font-medium">{{ $step['title'] }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="#" class="mt-8 inline-block bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Install the CLI</a>
                    </div>
                    <div class="lg:order-1">
                        <div class="aspect-video bg-gray-800 rounded-xl overflow-hidden border border-gray-800 flex items-center justify-center">
                            <div class="text-gray-500 text-sm">The Graphite CLI</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PR Inbox -->
            <div id="inbox" class="mb-24 border-b border-gray-800 pb-12 last:border-0 last:pb-0">
                <div class="grid lg:grid-cols-2 gap-12 items-start">
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-4">Inbox zero for your code changes</h2>
                        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                            Stay on top of every PR and review request in one unified inbox
                        </p>

                        <div class="space-y-6">
                            @php
                                $inboxSteps = [
                                    ['title' => 'Every change in one place', 'desc' => 'Stay on top of your teams pull requests from one dashboard. See reviews, CI status, stack info, and everything else you need to know about your PRs.'],
                                    ['title' => 'Fully customizable', 'desc' => 'Customize each inbox section to match your workflow. Filter PRs based on author, CI status, reviews, labels, and much much more.'],
                                    ['title' => 'As fast as you are', 'desc' => 'Keyboard shortcuts at-a-glance statuses and real-time GitHub sync help you stay up-to-date and take action on things that need your attention.'],
                                    ['title' => 'Pull requests the way they should be', 'desc' => 'File diffs version history comments and CI in one intuitive interface. Code review has never been this enjoyable.'],
                                ];
                            @endphp
                            @foreach($inboxSteps as $step)
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-sm font-bold text-white flex-shrink-0"></div>
                                    <div>
                                        <h4 class="text-white font-medium">{{ $step['title'] }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="#" class="mt-8 inline-block bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Get started</a>
                    </div>
                    <div>
                        <div class="aspect-video bg-gray-800 rounded-xl overflow-hidden border border-gray-800 flex items-center justify-center">
                            <div class="text-gray-500 text-sm">PR inbox</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphite Chat -->
            <div id="ai" class="mb-24 border-b border-gray-800 pb-12 last:border-0 last:pb-0">
                <div class="grid lg:grid-cols-2 gap-12 items-start">
                    <div class="lg:order-2">
                        <h2 class="text-3xl font-bold text-white mb-4">Graphite Chat</h2>
                        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                            Get immediate actionable feedback on every pull request with Graphite Agent.
                        </p>

                        <div class="space-y-6">
                            @php
                                $chatSteps = [
                                    ['title' => 'Instant feedback', 'desc' => 'Graphite Chat automatically scans opened PRs for bugs logical errors and other technical pitfalls so reviewers can focus on the big picture.'],
                                    ['title' => 'Codebase awareness', 'desc' => 'Graphite Chat ensures that every piece of feedback makes sense in the context of your codebase.'],
                                    ['title' => 'Custom rules', 'desc' => 'Define and enforce custom patterns with AI prompts and regex.'],
                                ];
                            @endphp
                            @foreach($chatSteps as $step)
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-sm font-bold text-white flex-shrink-0"></div>
                                    <div>
                                        <h4 class="text-white font-medium">{{ $step['title'] }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8">
                            <a href="#" class="text-sm font-medium text-purple-400 hover:text-purple-300 underline transition-colors">Learn more</a>
                            <a href="#" class="ml-4 inline-block bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Try Graphite Chat</a>
                        </div>
                    </div>
                    <div class="lg:order-1">
                        <div class="aspect-video bg-gray-800 rounded-xl overflow-hidden border border-gray-800 flex items-center justify-center">
                            <div class="text-gray-500 text-sm">Graphite Chat interface</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Merge Queue -->
            <div id="merge-queue" class="mb-24 border-b border-gray-800 pb-12 last:border-0 last:pb-0">
                <div class="grid lg:grid-cols-2 gap-12 items-start">
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-4">Graphite Merge Queue</h2>
                        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                            Eliminate merge conflicts and keep your main branch green whether you are a team of 10 or 10000
                        </p>

                        <div class="space-y-6">
                            @php
                                $mqSteps = [
                                    ['title' => 'Keep changes flowing', 'desc' => 'Graphite Merge Queue puts your merge process on autopilot keeping your engineers unblocked.'],
                                    ['title' => 'Merge from anywhere', 'desc' => 'Merge PRs from Graphite GitHub or even your terminal.'],
                                    ['title' => 'Save money and CI time', 'desc' => 'Powerful CI optimizations skip redundant tests saving you time and money.'],
                                ];
                            @endphp
                            @foreach($mqSteps as $step)
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-sm font-bold text-white flex-shrink-0"></div>
                                    <div>
                                        <h4 class="text-white font-medium">{{ $step['title'] }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="#" class="mt-8 inline-block bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Book a demo</a>
                    </div>
                    <div>
                        <div class="aspect-video bg-gray-800 rounded-xl overflow-hidden border border-gray-800 flex items-center justify-center">
                            <div class="text-gray-500 text-sm">Merge queue</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Insights -->
            <div id="insights" class="border-b border-gray-800 pb-12 last:border-0 last:pb-0">
                <div class="grid lg:grid-cols-2 gap-12 items-start">
                    <div class="lg:order-2">
                        <h2 class="text-3xl font-bold text-white mb-4">Graphite Insights</h2>
                        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
                            In-depth historical metrics that actually matter
                        </p>

                        <div class="space-y-6">
                            @php
                                $insightsSteps = [
                                    ['title' => 'Beyond vanity', 'desc' => 'Visualize and track data-driven metrics that are proven to enhance developer productivity.'],
                                    ['title' => 'Transparency', 'desc' => 'Graphite Insights empowers every member of your team with data regardless of their role.'],
                                    ['title' => 'A historical record', 'desc' => 'Graphite Insights measures developer trends over time allowing you to identify and fix bottlenecks in your engineering workflow.'],
                                ];
                            @endphp
                            @foreach($insightsSteps as $step)
                                <div class="flex gap-4">
                                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-sm font-bold text-white flex-shrink-0"></div>
                                    <div>
                                        <h4 class="text-white font-medium">{{ $step['title'] }}</h4>
                                        <p class="text-gray-400 text-sm">{{ $step['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <a href="#" class="mt-8 inline-block text-sm font-medium text-purple-400 hover:text-purple-300 underline transition-colors">Learn more</a>
                    </div>
                    <div class="lg:order-1">
                        <div class="grid grid-cols-2 gap-4">
                            @php $count = 8; @endphp
                            @for($i = 0; $i < $count; $i++)
                                <div class="aspect-square bg-gray-800 rounded-xl overflow-hidden border border-gray-800 flex items-center justify-center">
                                    <div class="text-gray-500 text-xs">insights</div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 bg-gray-900 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-6">Built for the worlds fastest engineering teams now available for everyone.</h2>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="#" class="bg-white text-gray-900 px-6 py-3 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Request a demo</a>
                <a href="#" class="bg-gray-800 text-white px-6 py-3 text-sm font-medium rounded-lg border border-gray-700 hover:bg-gray-700 transition-colors">Start free trial</a>
            </div>
        </div>
    </section>
@endsection
