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
    <section class="py-16 lg:py-24 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">Pricing plans</h1>
                <p class="text-lg text-gray-300">One tool. Everything you need to review and ship faster.</p>
            </div>

            <!-- Billing toggle -->
            <div class="flex items-center justify-center gap-4 mb-12">
                <span class="text-sm text-gray-400">Annual billing (20% off)</span>
                <button class="relative inline-flex h-6 w-11 items-center rounded-full bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 focus:ring-offset-gray-900">
                    <span class="translate-x-5.5 block h-4 w-4 rounded-full bg-white transition-transform"></span>
                </button>
            </div>

            <!-- Pricing cards -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <!-- Hobby -->
                <div class="bg-gray-800/50 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors">
                    <h3 class="text-lg font-bold text-white mb-2">Hobby</h3>
                    <p class="text-gray-400 text-sm mb-4">Code review essentials for personal projects.</p>
                    <div class="mb-6">
                        <span class="text-2xl font-bold text-white">Free</span>
                    </div>
                    <a href="#" class="w-full bg-gray-800 text-white px-4 py-2 text-sm font-medium rounded-lg border border-gray-700 hover:bg-gray-700 transition-colors mb-6">Sign up</a>
                    <ul class="space-y-3 text-sm text-gray-300 mb-6">
                        <li class="flex items-center gap-2">Personal account repos support</li>
                        <li class="flex items-center gap-2">Inbox and in-app notifications</li>
                        <li class="flex items-center gap-2">CLI for stacked PRs and simplified git commands</li>
                        <li class="flex items-center gap-2">MCP</li>
                        <li class="flex items-center gap-2">VSCode extension</li>
                        <li class="flex items-center gap-2">Limited access to Graphite Chat</li>
                        <li class="flex items-center gap-2">Limited AI Reviews</li>
                    </ul>
                </div>

                <!-- Starter -->
                <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 hover:border-gray-600 transition-colors">
                    <h3 class="text-lg font-bold text-white mb-2">Starter</h3>
                    <p class="text-gray-400 text-sm mb-4">For small teams looking to ship production-ready code, fast.</p>
                    <div class="mb-6">
                        <span class="text-2xl font-bold text-white">$20</span>
                        <span class="text-sm text-gray-400">Per user/month, billed annually</span>
                    </div>
                    <a href="#" class="w-full bg-white text-gray-900 px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors mb-6">Get started</a>
                    <ul class="space-y-3 text-sm text-gray-300 mb-6">
                        <li class="flex items-center gap-2">Everything in Hobby tier</li>
                        <li class="flex items-center gap-2">All GitHub Organization repos supported</li>
                        <li class="flex items-center gap-2">Slack notifications</li>
                        <li class="flex items-center gap-2">Team insights</li>
                    </ul>
                </div>

                <!-- Team -->
                <div class="bg-gray-800 border border-purple-500/50 rounded-xl p-6 hover:border-purple-400/50 transition-colors relative">
                    <div class="absolute top-0 right-0 bg-purple-600 text-white text-xs font-bold px-2 py-1 rounded-bl-lg rounded-tr-lg">Most popular</div>
                    <h3 class="text-lg font-bold text-white mb-2">Team</h3>
                    <p class="text-gray-400 text-sm mb-4">For growing teams looking to accelerate their review cycles and improve code quality with unlimited AI.</p>
                    <div class="mb-6">
                        <span class="text-2xl font-bold text-white">$40</span>
                        <span class="text-sm text-gray-400">Per user/month, billed annually</span>
                    </div>
                    <a href="#" class="w-full bg-white text-gray-900 px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors mb-6">Start free trial</a>
                    <ul class="space-y-3 text-sm text-gray-300 mb-6">
                        <li class="flex items-center gap-2">Everything in Starter tier</li>
                        <li class="flex items-center gap-2">Unlimited access to Graphite Chat</li>
                        <li class="flex items-center gap-2">Unlimited AI Reviews</li>
                        <li class="flex items-center gap-2">AI Review customizations</li>
                        <li class="flex items-center gap-2">Automations</li>
                        <li class="flex items-center gap-2">Merge Queue</li>
                    </ul>
                </div>

                <!-- Enterprise -->
                <div class="bg-gray-800 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors">
                    <h3 class="text-lg font-bold text-white mb-2">Enterprise</h3>
                    <p class="text-gray-400 text-sm mb-4">For growing orgs that need advanced control, security, and support.</p>
                    <div class="mb-6">
                        <span class="text-2xl font-bold text-white">Custom</span>
                    </div>
                    <a href="#" class="w-full bg-gray-800 text-white px-4 py-2 text-sm font-medium rounded-lg border border-gray-700 hover:bg-gray-700 transition-colors mb-6">Request a demo</a>
                    <ul class="space-y-3 text-sm text-gray-300 mb-6">
                        <li class="flex items-center gap-2">Everything in Team tier</li>
                        <li class="flex items-center gap-2">Advanced Merge Queue settings</li>
                        <li class="flex items-center gap-2">Custom analytics</li>
                        <li class="flex items-center gap-2">ACLs</li>
                        <li class="flex items-center gap-2">SAML</li>
                        <li class="flex items-center gap-2">Audit log (SIEM)</li>
                        <li class="flex items-center gap-2">GHES support</li>
                        <li class="flex items-center gap-2">Premium support and SLAs</li>
                        <li class="flex items-center gap-2">Custom MSA</li>
                        <li class="flex items-center gap-2">Custom payments</li>
                        <li class="flex items-center gap-2">Private uploads</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison table -->
    <section class="py-20 bg-gray-900 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white mb-4">Compare plans</h2>
                <p class="text-gray-300">Find the right plan for your team</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-800">
                            <th class="pb-4 text-sm font-semibold text-gray-400"></th>
                            <th class="pb-4 text-sm font-semibold text-gray-400">Hobby</th>
                            <th class="pb-4 text-sm font-semibold text-gray-400">Starter</th>
                            <th class="pb-4 text-sm font-semibold text-gray-400">Team</th>
                            <th class="pb-4 text-sm font-semibold text-gray-400">Enterprise</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['label' => 'Pull requests', 'values' => ['Personal account repos', 'All repos', 'All repos', 'All repos']],
                            ['label' => 'GitHub sync', 'values' => ['✓', '✓', '✓', '✓']],
                            ['label' => 'Inbox / Notifications', 'values' => ['✓', '✓', '✓', '✓']],
                            ['label' => 'Integrations', 'values' => ['Basic (Slack)', 'Basic (Slack)', 'Advanced', 'Advanced']],
                            ['label' => 'Stacking', 'values' => ['CLI / VSCode / MCP', 'CLI / VSCode / MCP', 'CLI / VSCode / MCP', 'CLI / VSCode / MCP']],
                            ['label' => 'Stack merge', 'values' => ['', '', '', '✓']],
                        ] as $row)
                            <tr class="border-b border-gray-800">
                                <td class="py-4 text-sm text-gray-300 font-medium">{{ $row['label'] }}</td>
                                @foreach($row['values'] as $value)
                                    <td class="py-4 text-sm text-gray-400">{{ $value }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
