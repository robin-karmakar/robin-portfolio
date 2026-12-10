@extends('layouts.app')

@section('content')
    <x-sections.hero />
    <x-sections.about />
    <x-sections.skills />

    {{-- সাময়িক প্লেসহোল্ডার (পরের ধাপে আসল সেকশন হবে) --}}
    @foreach (['projects' => 'Featured Projects', 'education' => 'Education', 'contact' => 'Get In Touch'] as $id => $label)
        <section id="{{ $id }}" class="flex min-h-[50vh] items-center border-t border-gold/10">
            <div class="container-page">
                <h2 class="section-title">{{ $label }}</h2>
                <p class="mt-4 text-muted">Coming in a later phase.</p>
            </div>
        </section>
    @endforeach
@endsection