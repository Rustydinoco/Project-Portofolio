<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('portfolio.profile.name', 'Internship Portfolio'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="pixel-shell antialiased text-[#141418]" x-data="portfolioApp()">
    <header class="sticky top-0 z-40 border-b-2 border-[#141418] bg-[#F5F2E8]/95 backdrop-blur-xs">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2.5 group">
                <span class="inline-flex h-8 w-8 items-center justify-center border-2 border-[#141418] bg-[#0D9488] shadow-[2px_2px_0_#141418]">
                    <svg viewBox="0 0 16 16" class="pixel-canvas h-6 w-6" aria-hidden="true">
                        {{-- Cat ears --}}
                        <rect x="2" y="2" width="3" height="3" fill="#141418"/>
                        <rect x="11" y="2" width="3" height="3" fill="#141418"/>
                        <rect x="3" y="3" width="2" height="2" fill="#D97706"/>
                        <rect x="11" y="3" width="2" height="2" fill="#D97706"/>
                        {{-- Head outline & amber coat --}}
                        <rect x="2" y="5" width="12" height="8" fill="#141418"/>
                        <rect x="3" y="5" width="10" height="7" fill="#F59E0B"/>
                        <rect x="4" y="4" width="8" height="1" fill="#141418"/>
                        <rect x="4" y="13" width="8" height="1" fill="#141418"/>
                        {{-- Eyes & shine --}}
                        <rect x="4" y="7" width="2" height="2" fill="#141418"/>
                        <rect x="10" y="7" width="2" height="2" fill="#141418"/>
                        <rect x="4" y="7" width="1" height="1" fill="#FFFDF7"/>
                        <rect x="10" y="7" width="1" height="1" fill="#FFFDF7"/>
                        {{-- Snout & nose --}}
                        <rect x="6" y="9" width="4" height="2" fill="#FFFDF7"/>
                        <rect x="7" y="9" width="2" height="1" fill="#141418"/>
                        {{-- Cheeks --}}
                        <rect x="3" y="9" width="1" height="1" fill="#D97706"/>
                        <rect x="12" y="9" width="1" height="1" fill="#D97706"/>
                    </svg>
                </span>
                <span class="font-pixel text-xs sm:text-sm tracking-tight text-[#141418]">
                    {{ config('portfolio.profile.name') }}
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6 font-pixel text-xs">
                <a href="{{ route('portfolio.index') }}#projects" class="hover:text-[#0D9488] transition-colors">{{ __('portfolio.nav.projects') }}</a>
                <a href="{{ route('portfolio.index') }}#mini-lab" class="hover:text-[#0D9488] transition-colors">{{ __('portfolio.nav.lab') }}</a>
                <a href="{{ route('portfolio.index') }}#tech-radar" class="hover:text-[#0D9488] transition-colors">{{ __('portfolio.nav.radar') }}</a>
            </nav>

            <div class="flex items-center gap-2">
                <div class="inline-flex border-2 border-[#141418] bg-[#FFFDF7] shadow-[2px_2px_0_#141418]" role="group" aria-label="Reader Mode">
                    <button type="button"
                            @click="setReaderMode('hr')"
                            :class="readerMode === 'hr' ? 'bg-[#141418] text-white' : 'text-[#141418] hover:bg-[#EFECE1]'"
                            class="px-2.5 py-1.5 font-pixel text-[10px] sm:text-[11px] cursor-pointer transition-colors">
                        {{ __('portfolio.nav.mode_hr') }}
                    </button>
                    <button type="button"
                            @click="setReaderMode('tech')"
                            :class="readerMode === 'tech' ? 'bg-[#0D9488] text-white' : 'text-[#141418] hover:bg-[#EFECE1]'"
                            class="border-l-2 border-[#141418] px-2.5 py-1.5 font-pixel text-[10px] sm:text-[11px] cursor-pointer transition-colors">
                        {{ __('portfolio.nav.mode_tech') }}
                    </button>
                </div>

                <div class="inline-flex border-2 border-[#141418] bg-[#FFFDF7] shadow-[2px_2px_0_#141418]">
                    <form method="POST" action="{{ route('locale.switch', ['locale' => 'id']) }}">
                        @csrf
                        <button type="submit"
                                class="px-2 py-1.5 font-pixel text-[10px] sm:text-[11px] cursor-pointer {{ app()->getLocale() === 'id' ? 'bg-[#D97706] text-[#141418]' : 'text-[#4A4A55] hover:bg-[#EFECE1]' }}">
                            ID
                        </button>
                    </form>
                    <form method="POST" action="{{ route('locale.switch', ['locale' => 'en']) }}">
                        @csrf
                        <button type="submit"
                                class="border-l-2 border-[#141418] px-2 py-1.5 font-pixel text-[10px] sm:text-[11px] cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-[#D97706] text-[#141418]' : 'text-[#4A4A55] hover:bg-[#EFECE1]' }}">
                            EN
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-20 border-t-2 border-[#141418] bg-[#FFFDF7]">
        <div class="mx-auto flex max-w-6xl flex-col sm:flex-row items-start sm:items-center justify-between gap-4 px-4 pt-8 pb-12 sm:px-6">
            <div>
                <p class="font-pixel text-xs text-[#141418]">{{ config('portfolio.profile.name') }}</p>
                <p class="mt-1 text-sm text-[#4A4A55]">{{ __('portfolio.footer.built_with') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-4 font-mono text-xs">
                @if (! empty(config('portfolio.profile.links.github')))
                    <a href="{{ config('portfolio.profile.links.github') }}" target="_blank" rel="noopener noreferrer" class="underline decoration-2 underline-offset-4 hover:text-[#0D9488]">GitHub</a>
                @endif
                @if (! empty(config('portfolio.profile.links.linkedin')))
                    <a href="{{ config('portfolio.profile.links.linkedin') }}" target="_blank" rel="noopener noreferrer" class="underline decoration-2 underline-offset-4 hover:text-[#0D9488]">LinkedIn</a>
                @endif
                @if (! empty(config('portfolio.profile.links.email')))
                    <a href="mailto:{{ config('portfolio.profile.links.email') }}" class="underline decoration-2 underline-offset-4 hover:text-[#0D9488]">{{ config('portfolio.profile.links.email') }}</a>
                @endif
                <a href="{{ route('portfolio.print') }}" class="underline decoration-2 underline-offset-4 hover:text-[#0D9488]">{{ __('portfolio.footer.print_version') }}</a>
            </div>
        </div>
    </footer>

    @include('components.pixel-pet')
</body>
</html>
