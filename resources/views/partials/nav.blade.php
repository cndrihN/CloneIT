<nav class="fixed top-0 w-full z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="text-xl font-bold text-white tracking-tight">
                    Graphite
                </a>
            </div>

            <!-- Desktop navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <div class="relative group">
                    <button class="text-gray-300 hover:text-white font-medium text-sm transition-colors">
                        Features
                        <svg class="ml-1 h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="absolute hidden group-hover:block mt-2 w-48 bg-gray-800 border border-gray-700 rounded-lg p-2 shadow-lg z-20">
                        <a href="{{ route('features') }}#cli" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">CLI</a>
                        <a href="{{ route('features') }}#merge-queue" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Merge queue</a>
                        <a href="{{ route('features') }}#insights" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Insights</a>
                        <a href="{{ route('features') }}#inbox" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">PR inbox</a>
                        <a href="{{ route('features') }}#ai" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">AI Reviews</a>
                        <a href="{{ route('features') }}#agents" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Agents</a>
                        <a href="{{ route('features') }}#chat" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Graphite Chat</a>
                    </div>
                </div>

                <div class="relative group">
                    <button class="text-gray-300 hover:text-white font-medium text-sm transition-colors">
                        Resources
                        <svg class="ml-1 h-3 w-3 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div class="absolute hidden group-hover:block mt-2 w-48 bg-gray-800 border border-gray-700 rounded-lg p-2 shadow-lg z-20">
                        <a href="/blog" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Blog</a>
                        <a href="{{ route('customers') }}" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Customers</a>
                        <a href="{{ route('pricing') }}" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Pricing</a>
                        <a href="#" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Status</a>
                        <a href="#" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Guides</a>
                        <a href="{{ route('features') }}#stacking" class="block px-3 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white rounded">Stacking workflow</a>
                    </div>
                </div>

                <a href="{{ route('customers') }}" class="text-sm text-gray-300 hover:text-white transition-colors">Customers</a>
                <a href="#" class="text-sm text-gray-300 hover:text-white transition-colors">Docs</a>
                <a href="{{ route('pricing') }}" class="text-sm text-gray-300 hover:text-white transition-colors">Pricing</a>
                <a href="#" class="text-sm text-gray-300 hover:text-white transition-colors">Contact</a>
                <a href="#" class="text-sm text-gray-300 hover:text-white transition-colors">Log in</a>
                <a href="#" class="bg-white text-gray-900 px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">Sign up</a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button class="text-gray-300 hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
