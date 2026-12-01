<section id="projects"
         class="mx-auto max-w-6xl px-4 py-14 sm:px-6 border-t-2 border-[#141418]"
         x-data="projectStatusBoard('{{ route('api.status') }}')">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="font-pixel text-xs text-[#0D9488]">{{ __('portfolio.projects.eyebrow') }}</p>
            <h2 class="mt-2 font-pixel text-xl sm:text-2xl text-[#141418]">{{ __('portfolio.projects.heading') }}</h2>
            <p class="mt-2 max-w-2xl text-sm text-[#4A4A55]">{{ __('portfolio.projects.subheading') }}</p>
        </div>

        <div class="inline-flex items-center gap-2 border-2 border-[#141418] bg-[#FFFDF7] px-3 py-1.5 font-mono text-xs">
            <span class="text-[#4A4A55]">VIEW:</span>
            <span class="font-bold text-[#141418]" x-text="readerMode === 'hr' ? '{{ __('portfolio.projects.hr_label') }}' : '{{ __('portfolio.projects.tech_label') }}'"></span>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        @foreach ($projects as $project)
            @php
                $projectKey = $project['key'];
                $repoSlug = \App\Services\ProjectStatusService::normalizeGithubSlug((string) ($project['repo_slug'] ?? ''));
                $repoHref = $repoSlug !== '' ? 'https://github.com/' . $repoSlug : '';
                $liveHref = $project['type'] === 'github' ? '' : trim((string) ($project['url'] ?? ''));
            @endphp
            <article class="pixel-card pixel-card-interactive flex flex-col justify-between p-5">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="pixel-badge bg-[#F5F2E8] text-[#141418]">
                            {{ $project['badge'][$locale] ?? $project['badge']['id'] }}
                        </span>

                        <span class="pixel-badge"
                              :class="{
                                  'bg-[#DCFCE7] text-[#14532D]': statusFor('{{ $projectKey }}') === 'online',
                                  'bg-[#FEE2E2] text-[#7F1D1D]': statusFor('{{ $projectKey }}') === 'unavailable',
                                  'bg-[#FEF3C7] text-[#78350F]': statusFor('{{ $projectKey }}') === 'unconfigured',
                                  'bg-[#EFECE1] text-[#4A4A55]': statusFor('{{ $projectKey }}') === 'checking'
                              }">
                            <span class="h-2 w-2"
                                  :class="{
                                      'bg-[#16A34A] pixel-led-live': statusFor('{{ $projectKey }}') === 'online',
                                      'bg-[#DC2626]': statusFor('{{ $projectKey }}') === 'unavailable',
                                      'bg-[#D97706]': statusFor('{{ $projectKey }}') === 'unconfigured',
                                      'bg-[#4A4A55]': statusFor('{{ $projectKey }}') === 'checking'
                                  }"></span>
                            <span x-show="statusFor('{{ $projectKey }}') === 'checking'">{{ __('portfolio.projects.status_checking') }}</span>
                            <span x-show="statusFor('{{ $projectKey }}') === 'online'" x-cloak>{{ __('portfolio.projects.status_online') }}</span>
                            <span x-show="statusFor('{{ $projectKey }}') === 'unavailable'" x-cloak>{{ __('portfolio.projects.status_unavailable') }}</span>
                            <span x-show="statusFor('{{ $projectKey }}') === 'unconfigured'" x-cloak>{{ __('portfolio.projects.status_unconfigured') }}</span>
                        </span>
                    </div>

                    <h3 class="mt-4 font-pixel text-sm sm:text-base leading-snug text-[#141418]">
                        {{ $project['title'][$locale] ?? $project['title']['id'] }}
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-[#4A4A55]" x-show="readerMode === 'hr'">
                        {{ $project['hr_summary'][$locale] ?? $project['hr_summary']['id'] }}
                    </p>

                    <p class="mt-3 text-sm leading-relaxed text-[#141418] bg-[#F5F2E8] border-l-4 border-[#0D9488] p-3 font-mono text-xs"
                       x-show="readerMode === 'tech'"
                       x-cloak>
                        {{ $project['tech_summary'][$locale] ?? $project['tech_summary']['id'] }}
                    </p>

                    <p class="mt-3 text-xs font-semibold text-[#0D9488]">
                        &gt; {{ $project['impact'][$locale] ?? $project['impact']['id'] }}
                    </p>
                </div>

                <div class="mt-5 border-t-2 border-[#141418] pt-4">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($project['stack'] as $tech)
                            <span class="border border-[#141418] bg-[#F5F2E8] px-2 py-0.5 font-mono text-[11px]">{{ $tech }}</span>
                        @endforeach
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                        @if ($project['type'] === 'github')
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($repoHref !== '')
                                    <a href="{{ $repoHref }}" target="_blank" rel="noopener noreferrer" class="pixel-btn pixel-btn-ghost text-[11px] py-1.5 px-3">
                                        {{ __('portfolio.projects.view_repo') }}
                                    </a>
                                @endif
                                <a href="#mini-lab" class="pixel-btn pixel-btn-primary text-[11px] py-1.5 px-3">
                                    {{ __('portfolio.projects.try_demo') }}
                                </a>
                            </div>
                            <template x-if="metaFor('{{ $projectKey }}').language">
                                <span class="font-mono text-[11px] text-[#4A4A55]"
                                      x-text="`${metaFor('{{ $projectKey }}').language} · ★ ${metaFor('{{ $projectKey }}').stars ?? 0}`"></span>
                            </template>
                        @elseif ($liveHref !== '' || $repoHref !== '')
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($liveHref !== '')
                                    <a href="{{ $liveHref }}" target="_blank" rel="noopener noreferrer" class="pixel-btn pixel-btn-primary text-[11px] py-1.5 px-3">
                                        {{ __('portfolio.projects.visit_live') }} -&gt;
                                    </a>
                                @endif
                                @if ($repoHref !== '')
                                    <a href="{{ $repoHref }}" target="_blank" rel="noopener noreferrer" class="pixel-btn pixel-btn-ghost text-[11px] py-1.5 px-3">
                                        {{ __('portfolio.projects.view_repo') }}
                                    </a>
                                @endif
                            </div>
                        @else
                            <span class="font-mono text-[11px] text-[#4A4A55]">
                                .env: {{ $projectKey === 'ukm_app' ? 'PORTFOLIO_UKM_URL' : 'PORTFOLIO_STREAMLIT_URL' }}
                            </span>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
