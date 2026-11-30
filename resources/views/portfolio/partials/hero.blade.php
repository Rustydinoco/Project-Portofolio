<section class="mx-auto max-w-6xl px-4 pt-12 pb-16 sm:px-6 lg:pt-20 lg:pb-24">
    <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7">
            <div class="hero-enter hero-enter-1 inline-flex items-center gap-2 border-2 border-[#141418] bg-[#FFFDF7] px-3 py-1 shadow-[3px_3px_0_#141418]">
                <span class="h-2.5 w-2.5 bg-[#16A34A] pixel-led-live"></span>
                <span class="font-pixel text-[11px] tracking-wide">{{ $profile['tag'] ?? 'INTERNSHIP CANDIDATE' }}<span class="pixel-cursor ml-0.5 text-[#0D9488]" aria-hidden="true">_</span></span>
            </div>

            <h1 class="hero-enter hero-enter-2 mt-6 font-pixel text-2xl sm:text-4xl leading-snug text-[#141418]">
                {{ $profile['headline'][$locale] ?? $profile['headline']['id'] }}
            </h1>

            <p class="hero-enter hero-enter-2 mt-4 max-w-2xl text-base sm:text-lg leading-relaxed text-[#4A4A55]">
                {{ $profile['bio'][$locale] ?? $profile['bio']['id'] }}
            </p>

            <div class="hero-enter hero-enter-3 mt-8 flex flex-wrap items-center gap-3">
                @if ($cvAvailable)
                    <a href="{{ route('cv.download') }}" class="pixel-btn pixel-btn-primary">
                        <svg viewBox="0 0 16 16" class="h-4 w-4 fill-current" aria-hidden="true">
                            <rect x="7" y="2" width="2" height="7"/>
                            <rect x="5" y="7" width="2" height="2"/>
                            <rect x="9" y="7" width="2" height="2"/>
                            <rect x="7" y="9" width="2" height="2"/>
                            <rect x="2" y="12" width="12" height="2"/>
                        </svg>
                        <span>{{ __('portfolio.hero.download_cv') }}</span>
                    </a>
                @else
                    <button type="button" disabled class="pixel-btn pixel-btn-ghost" title="Place public/cv/cv.pdf to enable">
                        <span>{{ __('portfolio.hero.cv_soon') }}</span>
                    </button>
                @endif

                <a href="#mini-lab" class="pixel-btn pixel-btn-amber">
                    <span>{{ __('portfolio.hero.try_lab') }}</span>
                    <span aria-hidden="true">-&gt;</span>
                </a>
            </div>
        </div>

        <div class="hero-enter hero-enter-3 lg:col-span-5">
            <div class="relative mx-auto max-w-sm lg:ml-auto lg:mr-0">
                {{-- Floating 8-bit micro-sprites around the portrait card --}}
                <svg viewBox="0 0 12 12" class="pixel-sparkle pointer-events-none absolute -top-4 -right-3 z-10 h-6 w-6" aria-hidden="true">
                    <rect x="5" y="0" width="2" height="12" fill="#D97706"/>
                    <rect x="0" y="5" width="12" height="2" fill="#D97706"/>
                    <rect x="4" y="4" width="4" height="4" fill="#FFFDF7"/>
                </svg>

                <svg viewBox="0 0 10 10" class="pixel-float pointer-events-none absolute -left-4 top-12 z-10 h-5 w-5" aria-hidden="true">
                    <rect x="1" y="1" width="8" height="8" fill="#0D9488"/>
                    <rect x="3" y="3" width="4" height="4" fill="#FFFDF7"/>
                </svg>

                <svg viewBox="0 0 12 8" class="pixel-float-delayed pointer-events-none absolute -bottom-3 -left-2 z-10 h-4 w-6" aria-hidden="true">
                    <rect x="0" y="2" width="4" height="4" fill="#141418"/>
                    <rect x="6" y="0" width="6" height="6" fill="#D97706"/>
                </svg>

                <div class="pixel-card p-5" x-data="pixelPortrait(@js($photoUrl), @js($pixelPhotoUrl))">
                    <div class="flex items-center justify-between gap-2 border-b-2 border-[#141418] pb-3">
                        <span class="font-pixel text-[11px]">PLAYER_CARD.SYS</span>

                        <div class="flex items-center gap-2">
                            @if ($photoUrl)
                                <button type="button"
                                        @click="toggle()"
                                        :aria-pressed="pixelated.toString()"
                                        :class="isPixelMode ? 'bg-[#0D9488] text-white' : 'bg-[#F5F2E8] text-[#141418] hover:bg-[#EFECE1]'"
                                        class="border-2 border-[#141418] px-2 py-0.5 font-pixel text-[10px] cursor-pointer transition-colors">
                                    {{ __('portfolio.hero.pixel_mode') }}
                                </button>
                            @endif
                            <span class="flex gap-1.5" aria-hidden="true">
                                <span class="h-2.5 w-2.5 border border-[#141418] bg-[#D97706]"></span>
                                <span class="h-2.5 w-2.5 border border-[#141418] bg-[#0D9488]"></span>
                            </span>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="relative mx-auto aspect-[4/5] max-w-[290px] overflow-hidden border-2 border-[#141418] bg-[#FAF8F2]"
                             @if ($photoUrl)
                                 @mouseenter="hovered = true"
                                 @mouseleave="hovered = false"
                                 @click="toggle()"
                                 role="button"
                                 tabindex="0"
                                 @keydown.enter.prevent="toggle()"
                                 @keydown.space.prevent="toggle()"
                             @endif>
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}"
                                     alt="{{ $profile['name'] }}"
                                     :class="isPixelMode ? 'opacity-0 scale-[1.03]' : 'opacity-100 scale-100'"
                                     class="h-full w-full object-cover object-top cursor-pointer select-none transition-all duration-500 ease-out">

                                @if ($pixelPhotoUrl)
                                    <img src="{{ $pixelPhotoUrl }}"
                                         alt="{{ $profile['name'] }} (Pixel Character)"
                                         :class="isPixelMode ? 'opacity-100 scale-100 pixel-char-idle' : 'opacity-0 scale-95 pointer-events-none'"
                                         class="pixel-canvas absolute inset-0 h-full w-full object-cover object-top cursor-pointer select-none bg-[#FAF8F2] transition-all duration-500 ease-out">
                                @else
                                    <canvas x-ref="canvas"
                                            :class="isPixelMode && ready ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'"
                                            aria-hidden="true"
                                            class="pixel-canvas absolute inset-0 h-full w-full cursor-pointer transition-all duration-500 ease-out"></canvas>
                                @endif

                                <span x-show="isPixelMode"
                                      x-transition.opacity.duration.300ms
                                      x-cloak
                                      class="absolute bottom-2 right-2 border-2 border-[#141418] bg-[#D97706] px-2 py-0.5 font-pixel text-[10px] text-[#141418] shadow-[2px_2px_0_#141418]">
                                    8-BIT
                                </span>
                            @else
                                <div class="pixel-avatar-fallback flex h-full w-full flex-col items-center justify-center bg-[#EFECE1] p-4 text-center">
                                    <svg viewBox="0 0 16 16" class="h-28 w-28" aria-hidden="true">
                                        <rect x="4" y="2" width="8" height="2" fill="#141418"/>
                                        <rect x="3" y="4" width="10" height="6" fill="#0D9488"/>
                                        <rect x="5" y="6" width="2" height="2" fill="#FFFDF7"/>
                                        <rect x="9" y="6" width="2" height="2" fill="#FFFDF7"/>
                                        <rect x="4" y="10" width="8" height="2" fill="#141418"/>
                                        <rect x="2" y="12" width="12" height="2" fill="#D97706"/>
                                    </svg>
                                    <span class="mt-3 font-mono text-[11px] text-[#4A4A55]">public/images/profile.jpg</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-4">
                            <p class="font-pixel text-xs text-[#141418]">
                                {{ $profile['name'] }}<span class="pixel-cursor ml-0.5 text-[#0D9488]" aria-hidden="true">_</span>
                            </p>
                            <p class="mt-1 text-xs leading-snug text-[#4A4A55]">
                                {{ $profile['role'][$locale] ?? $profile['role']['id'] }}
                            </p>
                            @if ($photoUrl)
                                <p class="mt-2 font-mono text-[10px] text-[#4A4A55]">
                                    &gt; {{ __('portfolio.hero.photo_hint') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <dl class="mt-5 grid grid-cols-3 gap-2 border-t-2 border-[#141418] pt-4 text-center">
                        <div class="border-2 border-[#141418] bg-[#F5F2E8] p-2">
                            <dt class="font-mono text-[10px] text-[#4A4A55]">LIVE</dt>
                            <dd class="font-pixel text-sm text-[#141418]">{{ count($projects) }}</dd>
                        </div>
                        <div class="border-2 border-[#141418] bg-[#F5F2E8] p-2">
                            <dt class="font-mono text-[10px] text-[#4A4A55]">LAB</dt>
                            <dd class="font-pixel text-sm text-[#0D9488]">ON</dd>
                        </div>
                        <div class="border-2 border-[#141418] bg-[#F5F2E8] p-2">
                            <dt class="font-mono text-[10px] text-[#4A4A55]">RADAR</dt>
                            <dd class="font-pixel text-sm text-[#D97706]">{{ count($radarPosts) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>
