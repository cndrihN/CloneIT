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

    <!-- Page Header -->
    <section class="py-12 bg-gray-900 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 mb-4">
                <a href="{{ route('customers') }}" class="text-sm text-gray-400 hover:text-white transition-colors">Customer stories</a>
                <svg class="w-3 h-3 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-sm text-gray-500">{{ $data['company'] }}</span>
            </div>
            <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">{{ $data['title'] }}</h1>
            <div class="flex items-center gap-4 text-gray-400 text-sm">
                <span>For <a href="{{ $data['companyUrl'] ?? '#' }}" class="text-purple-400 hover:text-purple-300 underline">{{ $data['company'] }}</a> an AI-assisted AppSec platform</span>
            </div>
        </div>
    </section>

    <!-- Content -->
    <section class="py-20 bg-gray-900">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="prose prose-invert text-gray-300 max-w-none">
                {!! $data['content'] !!}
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
