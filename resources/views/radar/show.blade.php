@extends('layouts.app')

@section('title', $post['title'] . ' — Tech Radar')

@section('content')
    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6"
             x-data="{
                 count: {{ $post['insightful_count'] }},
                 reacted: {{ $hasReacted ? 'true' : 'false' }},
                 async react() {
                     if (this.reacted) return;
                     const token = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') ?? '';
                     const res = await fetch('{{ route('api.radar.react', ['slug' => $post['slug']]) }}', {
                         method: 'POST',
                         headers: { Accept: 'application/json', 'X-CSRF-TOKEN': token }
                     });
                     if (res.ok) {
                         const data = await res.json();
                         this.count = data.insightful_count;
                         this.reacted = true;
                     }
                 }
             }">
        <a href="{{ route('portfolio.index') }}#tech-radar" class="pixel-btn pixel-btn-ghost text-xs py-1.5 px-3">
            &lt;- {{ __('portfolio.radar.back_home') }}
        </a>

        <div class="mt-6 pixel-card p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3 font-[var(--font-mono)] text-xs text-[#4A4A55]">
                <span>{{ $post['date'] }}</span>
                <span>·</span>
                <span>{{ $post['reading_minutes'] }} {{ __('portfolio.radar.min_read') }}</span>
            </div>

            <h1 class="mt-3 font-[var(--font-pixel)] text-xl sm:text-2xl leading-snug text-[#141418]">
                {{ $post['title'] }}
            </h1>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach ($post['tags'] as $tag)
                    <span class="border border-[#141418] bg-[#F5F2E8] px-2 py-0.5 font-[var(--font-mono)] text-xs">#{{ $tag }}</span>
                @endforeach
            </div>

            <div class="mt-6 border-2 border-[#141418] bg-[#F5F2E8] p-4">
                <p class="font-[var(--font-pixel)] text-[11px] text-[#0D9488]">{{ __('portfolio.radar.takeaway') }}</p>
                <p class="mt-1.5 text-sm font-medium text-[#141418]">{{ $post['takeaway'] }}</p>
            </div>

            <div class="pixel-prose mt-6">
                {!! $post['body_html'] !!}
            </div>

            <div class="mt-8 flex items-center justify-between border-t-2 border-[#141418] pt-5">
                <span class="font-[var(--font-mono)] text-xs text-[#4A4A55]">Tech Radar // {{ $post['slug'] }}</span>
                <button type="button"
                        @click="react"
                        :disabled="reacted"
                        class="pixel-btn"
                        :class="reacted ? 'pixel-btn-amber' : 'pixel-btn-primary'">
                    <span>★ {{ __('portfolio.radar.insightful') }}</span>
                    <span x-text="`(${count})`"></span>
                </button>
            </div>
        </div>
    </article>
@endsection
