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
                <h1 class="text-3xl lg:text-4xl font-bold text-white mb-4">Customer stories</h1>
                <p class="text-lg text-gray-300">Trusted by builders.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($customers as $cust)
                    <div class="bg-gray-800 border border-gray-800 rounded-xl p-6 hover:border-gray-600 transition-colors">
                        <p class="text-gray-400 text-sm italic mb-4">"{{ $cust['quote'] }}"</p>
                        <a href="{{ route('customer.show', ['slug' => $cust['slug']]) }}" class="text-sm font-medium text-purple-400 hover:text-purple-300 underline transition-colors">Read the case study</a>
                    </div>
                @endforeach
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
