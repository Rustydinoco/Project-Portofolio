<section class="mx-auto max-w-6xl px-4 pt-12 pb-16 sm:px-6 lg:pt-20 lg:pb-24">
    <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-8">
            <div class="inline-flex items-center gap-2 border-2 border-[#141418] bg-[#FFFDF7] px-3 py-1 shadow-[3px_3px_0_#141418]">
                <span class="h-2.5 w-2.5 bg-[#16A34A] pixel-led-live"></span>
                <span class="font-[var(--font-pixel)] text-[11px] tracking-wide">{{ $profile['tag'] ?? 'INTERNSHIP CANDIDATE' }}</span>
            </div>

            <h1 class="mt-6 font-[var(--font-pixel)] text-2xl sm:text-4xl leading-snug text-[#141418]">
                {{ $profile['headline'][$locale] ?? $profile['headline']['id'] }}
            </h1>

            <p class="mt-4 max-w-2xl text-base sm:text-lg leading-relaxed text-[#4A4A55]">
                {{ $profile['bio'][$locale] ?? $profile['bio']['id'] }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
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

        <div class="lg:col-span-4">
            <div class="pixel-card p-5">
                <div class="flex items-center justify-between border-b-2 border-[#141418] pb-3">
                    <span class="font-[var(--font-pixel)] text-[11px]">PLAYER_CARD.SYS</span>
                    <span class="flex gap-1.5" aria-hidden="true">
                        <span class="h-2.5 w-2.5 border border-[#141418] bg-[#D97706]"></span>
                        <span class="h-2.5 w-2.5 border border-[#141418] bg-[#0D9488]"></span>
                    </span>
                </div>

                <div class="mt-4 flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center border-2 border-[#141418] bg-[#EFECE1]">
                        <svg viewBox="0 0 16 16" class="h-10 w-10" aria-hidden="true">
                            <rect x="4" y="2" width="8" height="2" fill="#141418"/>
                            <rect x="3" y="4" width="10" height="6" fill="#0D9488"/>
                            <rect x="5" y="6" width="2" height="2" fill="#FFFDF7"/>
                            <rect x="9" y="6" width="2" height="2" fill="#FFFDF7"/>
                            <rect x="4" y="10" width="8" height="2" fill="#141418"/>
                            <rect x="2" y="12" width="12" height="2" fill="#D97706"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-[var(--font-pixel)] text-xs text-[#141418]">{{ $profile['name'] }}</p>
                        <p class="mt-1 text-xs leading-snug text-[#4A4A55]">{{ $profile['role'][$locale] ?? $profile['role']['id'] }}</p>
                    </div>
                </div>

                <dl class="mt-5 grid grid-cols-3 gap-2 border-t-2 border-[#141418] pt-4 text-center">
                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-2">
                        <dt class="font-[var(--font-mono)] text-[10px] text-[#4A4A55]">LIVE</dt>
                        <dd class="font-[var(--font-pixel)] text-sm text-[#141418]">3</dd>
                    </div>
                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-2">
                        <dt class="font-[var(--font-mono)] text-[10px] text-[#4A4A55]">LAB</dt>
                        <dd class="font-[var(--font-pixel)] text-sm text-[#0D9488]">ON</dd>
                    </div>
                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-2">
                        <dt class="font-[var(--font-mono)] text-[10px] text-[#4A4A55]">RADAR</dt>
                        <dd class="font-[var(--font-pixel)] text-sm text-[#D97706]">{{ count($radarPosts) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</section>
