<section class="mx-auto max-w-6xl px-4 pt-8 pb-16 sm:px-6 lg:pt-14 lg:pb-20">
    <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7">
            <div class="hero-enter hero-enter-1 relative mb-5 max-w-md pt-7" x-data="nekoDock()">
                {{-- Perched sleeping / awake pixel cat on top edge of NEKO.SYS --}}
                <button type="button"
                        @click="wake()"
                        aria-label="{{ __('portfolio.hero.neko_sleep_aria') }}"
                        title="{{ __('portfolio.hero.neko_sleep_aria') }}"
                        class="neko-sleeping-cat group absolute top-0 right-5 z-10 flex items-end gap-1 cursor-pointer focus:outline-none">
                    <span x-show="!awake"
                          class="neko-zzz mb-3 font-pixel text-[10px] leading-none text-[#4A4A55] select-none">
                        z Z
                    </span>
                    <svg viewBox="0 0 9 8"
                         x-show="awake"
                         x-cloak
                         aria-hidden="true"
                         class="mb-4 h-3.5 w-3.5">
                        <rect x="1" y="1" width="2" height="2" fill="#DC2626"/>
                        <rect x="6" y="1" width="2" height="2" fill="#DC2626"/>
                        <rect x="0" y="2" width="9" height="2" fill="#DC2626"/>
                        <rect x="1" y="4" width="7" height="1" fill="#DC2626"/>
                        <rect x="2" y="5" width="5" height="1" fill="#DC2626"/>
                        <rect x="3" y="6" width="3" height="1" fill="#DC2626"/>
                        <rect x="4" y="7" width="1" height="1" fill="#DC2626"/>
                    </svg>

                    {{-- Sleeping curled cat SVG (16x10 pixel grid) --}}
                    <svg viewBox="0 0 16 10"
                         x-show="!awake"
                         aria-hidden="true"
                         class="pixel-canvas h-7 w-11">
                        {{-- Ears --}}
                        <rect x="2" y="1" width="2" height="2" fill="#141418"/>
                        <rect x="6" y="1" width="2" height="2" fill="#141418"/>
                        <rect x="3" y="2" width="1" height="1" fill="#D97706"/>
                        <rect x="6" y="2" width="1" height="1" fill="#D97706"/>
                        {{-- Head & curled body --}}
                        <rect x="2" y="3" width="6" height="5" fill="#141418"/>
                        <rect x="3" y="3" width="4" height="4" fill="#F59E0B"/>
                        {{-- Closed sleeping eyes --}}
                        <rect x="3" y="5" width="2" height="1" fill="#141418"/>
                        <rect x="6" y="5" width="1" height="1" fill="#141418"/>
                        {{-- Teal collar --}}
                        <rect x="7" y="4" width="1" height="4" fill="#0D9488"/>
                        {{-- Curled back & tail --}}
                        <rect x="8" y="4" width="6" height="5" fill="#141418"/>
                        <rect x="8" y="5" width="5" height="3" fill="#D97706"/>
                        <rect x="12" y="7" width="3" height="2" fill="#F59E0B"/>
                        <rect x="11" y="8" width="4" height="1" fill="#141418"/>
                        {{-- Tucked paws --}}
                        <rect x="2" y="8" width="10" height="2" fill="#141418"/>
                        <rect x="3" y="8" width="2" height="1" fill="#FFFDF7"/>
                        <rect x="6" y="8" width="2" height="1" fill="#FFFDF7"/>
                    </svg>

                    {{-- Awake perched cat SVG --}}
                    <svg viewBox="0 0 16 10"
                         x-show="awake"
                         x-cloak
                         aria-hidden="true"
                         class="pixel-canvas h-7 w-11">
                        {{-- Ears --}}
                        <rect x="2" y="0" width="2" height="2" fill="#141418"/>
                        <rect x="6" y="0" width="2" height="2" fill="#141418"/>
                        <rect x="3" y="1" width="1" height="1" fill="#D97706"/>
                        <rect x="6" y="1" width="1" height="1" fill="#D97706"/>
                        {{-- Head --}}
                        <rect x="2" y="2" width="6" height="6" fill="#141418"/>
                        <rect x="3" y="2" width="4" height="5" fill="#F59E0B"/>
                        {{-- Alert open eyes --}}
                        <rect x="3" y="4" width="1" height="2" fill="#141418"/>
                        <rect x="6" y="4" width="1" height="2" fill="#141418"/>
                        <rect x="5" y="6" width="1" height="1" fill="#FFFDF7"/>
                        {{-- Teal collar --}}
                        <rect x="7" y="4" width="1" height="4" fill="#0D9488"/>
                        {{-- Body & perked tail --}}
                        <rect x="8" y="4" width="6" height="5" fill="#141418"/>
                        <rect x="8" y="5" width="5" height="3" fill="#D97706"/>
                        <rect x="13" y="2" width="2" height="5" fill="#141418"/>
                        <rect x="13" y="3" width="1" height="3" fill="#F59E0B"/>
                        {{-- Paws --}}
                        <rect x="2" y="8" width="10" height="2" fill="#141418"/>
                        <rect x="3" y="8" width="2" height="1" fill="#FFFDF7"/>
                        <rect x="6" y="8" width="2" height="1" fill="#FFFDF7"/>
                    </svg>
                </button>

                <div class="flex flex-wrap items-center justify-between gap-2 border-2 border-[#141418] bg-[#FFFDF7] px-3.5 py-2.5 shadow-[3px_3px_0_#141418]">
                    <div class="flex flex-wrap items-center gap-2 font-mono text-[11px]">
                        <span class="h-2.5 w-2.5 border border-[#141418]"
                              :class="{
                                  'bg-[#16A34A]': status === 'walk',
                                  'bg-[#D97706]': status === 'sit',
                                  'bg-[#0D9488]': status === 'hop'
                              }"></span>
                        <span class="font-pixel text-[10px] text-[#141418]">NEKO.SYS</span>
                        <span class="text-[#4A4A55]">·</span>
                        <span class="font-bold text-[#0D9488]"
                              x-text="status === 'hop' ? '{{ __('portfolio.hero.neko_happy') }}' : (status === 'sit' ? '{{ __('portfolio.hero.neko_sitting') }}' : '{{ __('portfolio.hero.neko_walking') }}')"></span>
                        <span class="text-[#4A4A55]">·</span>
                        <span class="text-[#4A4A55]">{{ __('portfolio.hero.neko_pets') }}: <strong class="text-[#141418]" x-text="pets">0</strong></span>
                    </div>

                    <button type="button"
                            @click="giveTreat()"
                            class="pixel-btn pixel-btn-ghost px-2.5 py-1 text-[10px]">
                        <svg viewBox="0 0 12 8" class="h-3 w-4" aria-hidden="true">
                            <rect x="0" y="2" width="2" height="4" fill="#0D9488"/>
                            <rect x="2" y="1" width="6" height="6" fill="#0D9488"/>
                            <rect x="8" y="2" width="3" height="4" fill="#0D9488"/>
                            <rect x="9" y="3" width="1" height="1" fill="#FFFDF7"/>
                        </svg>
                        <span>{{ __('portfolio.hero.neko_treat') }}</span>
                    </button>
                </div>
            </div>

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

        <div class="hero-enter hero-enter-3 lg:col-span-5"
             x-data="{ profileModalOpen: false, activeTab: 'education' }"
             @keydown.escape.window="profileModalOpen = false">
            <div class="relative mx-auto max-w-sm lg:ml-auto lg:mr-0">
                {{-- Crisp static 8-bit corner accent --}}
                <svg viewBox="0 0 12 12" class="pointer-events-none absolute -top-3 -right-3 z-10 h-5 w-5" aria-hidden="true">
                    <rect x="5" y="0" width="2" height="12" fill="#D97706"/>
                    <rect x="0" y="5" width="12" height="2" fill="#D97706"/>
                    <rect x="4" y="4" width="4" height="4" fill="#FFFDF7"/>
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
                                     fetchpriority="high"
                                     :class="isPixelMode ? 'opacity-0 scale-[1.03]' : 'opacity-100 scale-100'"
                                     class="h-full w-full object-cover object-top cursor-pointer select-none transition-[opacity,transform] duration-300 ease-out">

                                @if ($pixelPhotoUrl)
                                    <img src="{{ $pixelPhotoUrl }}"
                                         alt="{{ $profile['name'] }} (Pixel Character)"
                                         decoding="async"
                                         :class="isPixelMode ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'"
                                         class="pixel-canvas absolute inset-0 h-full w-full object-cover object-top cursor-pointer select-none bg-[#FAF8F2] transition-[opacity,transform] duration-300 ease-out">
                                @else
                                    <canvas x-ref="canvas"
                                            :class="isPixelMode && ready ? 'opacity-100 scale-100' : 'opacity-0 scale-95 pointer-events-none'"
                                            aria-hidden="true"
                                            class="pixel-canvas absolute inset-0 h-full w-full cursor-pointer transition-[opacity,transform] duration-300 ease-out"></canvas>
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
                            <div @click="profileModalOpen = true"
                                 class="cursor-pointer rounded-none group">
                                <p class="font-pixel text-xs text-[#141418] group-hover:text-[#0D9488] transition-colors">
                                    {{ $profile['name'] }}<span class="pixel-cursor ml-0.5 text-[#0D9488]" aria-hidden="true">_</span>
                                </p>
                                <p class="mt-1 text-xs leading-snug text-[#4A4A55]">
                                    {{ $profile['role'][$locale] ?? $profile['role']['id'] }}
                                </p>
                                @if (! empty($profile['education']['university']))
                                    <p class="mt-1.5 font-mono text-[11px] font-semibold text-[#141418]">
                                        {{ $profile['education']['university'] }}
                                    </p>
                                @endif
                            </div>

                            @if ($photoUrl)
                                <p class="mt-2 font-mono text-[10px] text-[#4A4A55]">
                                    &gt; {{ __('portfolio.hero.photo_hint') }}
                                </p>
                            @endif

                            <button type="button"
                                    @click="profileModalOpen = true"
                                    class="pixel-btn pixel-btn-ghost mt-3 w-full text-[11px] py-2">
                                <span>{{ __('portfolio.hero.view_profile') }}</span>
                                <span aria-hidden="true">-&gt;</span>
                            </button>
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

            <template x-teleport="body">
                <div x-show="profileModalOpen"
                     x-transition.opacity.duration.200ms
                     x-cloak
                     @click.self="profileModalOpen = false"
                     role="dialog"
                     aria-modal="true"
                     aria-labelledby="profile-modal-title"
                     class="fixed inset-0 z-50 flex items-center justify-center bg-[#141418]/60 p-4">
                    <div class="pixel-card w-full max-w-2xl bg-[#FFFDF7]">
                        <div class="flex items-center justify-between gap-3 border-b-2 border-[#141418] bg-[#F5F2E8] px-5 py-3">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 bg-[#0D9488]"></span>
                                <h2 id="profile-modal-title" class="font-pixel text-xs sm:text-sm text-[#141418]">
                                    {{ __('portfolio.hero.profile_modal_title') }}
                                </h2>
                            </div>
                            <button type="button"
                                    @click="profileModalOpen = false"
                                    aria-label="{{ __('portfolio.hero.close') }}"
                                    class="border-2 border-[#141418] bg-[#FFFDF7] px-2.5 py-0.5 font-pixel text-xs text-[#141418] shadow-[2px_2px_0_#141418] hover:bg-[#FEE2E2] cursor-pointer">
                                X
                            </button>
                        </div>

                        <div class="flex flex-wrap border-b-2 border-[#141418] bg-[#FAF8F2]">
                            <button type="button"
                                    @click="activeTab = 'education'"
                                    :class="activeTab === 'education' ? 'bg-[#0D9488] text-white' : 'text-[#141418] hover:bg-[#EFECE1]'"
                                    class="border-r-2 border-[#141418] px-4 py-2.5 font-pixel text-[11px] cursor-pointer transition-colors">
                                {{ __('portfolio.hero.tab_education') }}
                            </button>
                            <button type="button"
                                    @click="activeTab = 'work'"
                                    :class="activeTab === 'work' ? 'bg-[#0D9488] text-white' : 'text-[#141418] hover:bg-[#EFECE1]'"
                                    class="border-r-2 border-[#141418] px-4 py-2.5 font-pixel text-[11px] cursor-pointer transition-colors">
                                {{ __('portfolio.hero.tab_work') }}
                            </button>
                            <button type="button"
                                    @click="activeTab = 'org'"
                                    :class="activeTab === 'org' ? 'bg-[#0D9488] text-white' : 'text-[#141418] hover:bg-[#EFECE1]'"
                                    class="border-r-2 border-[#141418] px-4 py-2.5 font-pixel text-[11px] cursor-pointer transition-colors">
                                {{ __('portfolio.hero.tab_org') }}
                            </button>
                        </div>

                        <div class="max-h-[70vh] overflow-y-auto p-5 sm:p-6">
                            @php
                                $education = $profile['education'] ?? [];
                                $workItems = $profile['work_experience'] ?? [];
                                $orgItems = $profile['organization_experience'] ?? [];
                            @endphp

                            {{-- Tab 1: Education --}}
                            <div x-show="activeTab === 'education'" class="space-y-4">
                                <div class="border-2 border-[#141418] bg-[#F5F2E8] p-4">
                                    <dl class="grid gap-3 sm:grid-cols-2">
                                        <div>
                                            <dt class="font-mono text-[11px] text-[#4A4A55]">{{ __('portfolio.hero.label_university') }}</dt>
                                            <dd class="mt-0.5 font-pixel text-xs sm:text-sm text-[#141418]">
                                                {{ $education['university'] ?? '-' }}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="font-mono text-[11px] text-[#4A4A55]">{{ __('portfolio.hero.label_period') }}</dt>
                                            <dd class="mt-0.5 font-mono text-xs font-semibold text-[#0D9488]">
                                                {{ $education['period'][$locale] ?? ($education['period']['id'] ?? '-') }}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="font-mono text-[11px] text-[#4A4A55]">{{ __('portfolio.hero.label_faculty') }}</dt>
                                            <dd class="mt-0.5 text-sm font-medium text-[#141418]">
                                                {{ $education['faculty'][$locale] ?? ($education['faculty']['id'] ?? '-') }}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt class="font-mono text-[11px] text-[#4A4A55]">{{ __('portfolio.hero.label_major') }}</dt>
                                            <dd class="mt-0.5 text-sm font-medium text-[#141418]">
                                                {{ $education['major'][$locale] ?? ($education['major']['id'] ?? '-') }}
                                            </dd>
                                        </div>
                                    </dl>
                                </div>

                                @if (! empty($education['notes'][$locale] ?? $education['notes']['id'] ?? []))
                                    <ul class="space-y-2 text-sm text-[#4A4A55]">
                                        @foreach ($education['notes'][$locale] ?? $education['notes']['id'] as $note)
                                            <li class="flex items-start gap-2">
                                                <span class="font-mono font-bold text-[#0D9488]">&gt;</span>
                                                <span>{{ $note }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            {{-- Tab 2: Work Experience --}}
                            <div x-show="activeTab === 'work'" x-cloak class="space-y-4">
                                @forelse ($workItems as $item)
                                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-4">
                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <div>
                                                <h3 class="font-pixel text-xs sm:text-sm text-[#141418]">
                                                    {{ $item['role'][$locale] ?? ($item['role']['id'] ?? '') }}
                                                </h3>
                                                <p class="mt-1 text-sm font-semibold text-[#0D9488]">
                                                    {{ $item['company'][$locale] ?? ($item['company']['id'] ?? '') }}
                                                </p>
                                            </div>
                                            <span class="border border-[#141418] bg-[#FFFDF7] px-2 py-0.5 font-mono text-[11px] text-[#4A4A55]">
                                                {{ $item['period'][$locale] ?? ($item['period']['id'] ?? '') }}
                                            </span>
                                        </div>
                                        @if (! empty($item['highlights'][$locale] ?? $item['highlights']['id'] ?? []))
                                            <ul class="mt-3 space-y-1.5 text-sm text-[#4A4A55]">
                                                @foreach ($item['highlights'][$locale] ?? $item['highlights']['id'] as $point)
                                                    <li class="flex items-start gap-2">
                                                        <span class="font-mono font-bold text-[#D97706]">&gt;</span>
                                                        <span>{{ $point }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-sm text-[#4A4A55]">{{ __('portfolio.hero.empty_experience') }}</p>
                                @endforelse
                            </div>

                            {{-- Tab 3: Organization Experience --}}
                            <div x-show="activeTab === 'org'" x-cloak class="space-y-4">
                                @forelse ($orgItems as $item)
                                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-4">
                                        <div class="flex flex-wrap items-start justify-between gap-2">
                                            <div>
                                                <h3 class="font-pixel text-xs sm:text-sm text-[#141418]">
                                                    {{ $item['role'][$locale] ?? ($item['role']['id'] ?? '') }}
                                                </h3>
                                                <p class="mt-1 text-sm font-semibold text-[#0D9488]">
                                                    {{ $item['organization'][$locale] ?? ($item['organization']['id'] ?? '') }}
                                                </p>
                                            </div>
                                            <span class="border border-[#141418] bg-[#FFFDF7] px-2 py-0.5 font-mono text-[11px] text-[#4A4A55]">
                                                {{ $item['period'][$locale] ?? ($item['period']['id'] ?? '') }}
                                            </span>
                                        </div>
                                        @if (! empty($item['highlights'][$locale] ?? $item['highlights']['id'] ?? []))
                                            <ul class="mt-3 space-y-1.5 text-sm text-[#4A4A55]">
                                                @foreach ($item['highlights'][$locale] ?? $item['highlights']['id'] as $point)
                                                    <li class="flex items-start gap-2">
                                                        <span class="font-mono font-bold text-[#D97706]">&gt;</span>
                                                        <span>{{ $point }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-sm text-[#4A4A55]">{{ __('portfolio.hero.empty_experience') }}</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</section>
