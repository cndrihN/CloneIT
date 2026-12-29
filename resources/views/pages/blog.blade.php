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

    <!-- Hero -->
    <section class="py-16 lg:py-24 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">Blog</h1>
                <p class="text-lg text-gray-300">Engineering insights and updates from the Graphite team.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($posts as $post)
                    <div class="bg-gray-800 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors">
                        <span class="text-xs font-medium text-purple-400 mb-2 block">{{ $post['date'] }}</span>
                        <h3 class="text-lg font-bold text-white mb-3">{{ $post['title'] }}</h3>
                        <p class="text-gray-400 text-sm mb-4">{{ $post['excerpt'] }}</p>
                        <a href="{{ route('blog.show', ['slug' => $post['slug']]) }}" class="text-sm font-medium text-purple-400 hover:text-purple-300 underline transition-colors">Read more →</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
