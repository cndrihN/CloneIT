@extends('layouts.app')

@section('content')
    <!-- Announcement Banner -->
    <div class="bg-gray-800 border-b border-gray-800 py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-center text-xs text-gray-300">
                <span class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-500 animate-pulse"></span>
                    Cursor Cloud Agents are now in Graphite. Create review and ship without leaving your PR.
                </span>
                <a href="#" class="ml-4 text-purple-400 hover:text-purple-300 underline">Read more</a>
            </div>
        </div>
    </div>

    <!-- Docs Layout -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Sidebar -->
                <aside class="lg:w-1/4 flex-shrink-0 hidden lg:block">
                    <nav class="space-y-2">
                        <a href="{{ route('docs.show', ['slug' => 'slack-notifications']) }}" class="block px-4 py-2 text-sm rounded-lg {{ $slug == 'slack-notifications' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/50' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors border-transparent">Slack notifications</a>
                        <a href="{{ route('docs.show', ['slug' => 'stacking-and-ci']) }}" class="block px-4 py-2 text-sm rounded-lg {{ $slug == 'stacking-and-ci' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/50' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors border-transparent">Stacking and CI</a>
                        <a href="{{ route('docs.show', ['slug' => 'install-the-cli']) }}" class="block px-4 py-2 text-sm rounded-lg {{ $slug == 'install-the-cli' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/50' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors border-transparent">Install the CLI</a>
                        <a href="{{ route('docs.show', ['slug' => 'ai-reviews']) }}" class="block px-4 py-2 text-sm rounded-lg {{ $slug == 'ai-reviews' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/50' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors border-transparent">AI Reviews</a>
                        <a href="{{ route('docs.show', ['slug' => 'insights']) }}" class="block px-4 py-2 text-sm rounded-lg {{ $slug == 'insights' ? 'bg-purple-600/20 text-purple-400 border border-purple-500/50' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} transition-colors border-transparent">Insights</a>
                    </nav>
                </aside>

                <!-- Content -->
                <div class="lg:w-3/4">
                    <div class="prose prose-invert text-gray-300 max-w-none">
                        <h1 class="text-3xl font-bold text-white mb-6">{{ $data['title'] }}</h1>
                        {!! $data['content'] !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
