<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('portfolio.print.page_title') }} - {{ $profile['name'] ?? 'Portfolio' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased text-[#141418]">
@php
    $education = $profile['education'] ?? [];
    $workItems = $profile['work_experience'] ?? [];
    $orgItems = $profile['organization_experience'] ?? [];
    $skills = $profile['skills'] ?? [];
    $certifications = $profile['certifications'] ?? [];
    $links = $profile['links'] ?? [];
    $selfProject = __('portfolio.print.self_project');

    $buildProjectCard = static function (array $project, int $number, string $locale, string $siteUrl): array {
        $repoSlug = \App\Services\ProjectStatusService::normalizeGithubSlug((string) ($project['repo_slug'] ?? ''));
        $repoHref = $repoSlug !== '' ? 'https://github.com/' . $repoSlug : '';
        $liveHref = trim((string) ($project['url'] ?? ''));
        $cardLinks = [];

        if (($project['type'] ?? '') === 'github') {
            $gitHref = $repoHref !== '' ? $repoHref : $liveHref;
            if ($gitHref !== '') {
                $cardLinks[] = ['label' => __('portfolio.print.repo_link_label'), 'url' => $gitHref, 'primary' => false];
            }
            $cardLinks[] = ['label' => __('portfolio.print.demo_link_label'), 'url' => $siteUrl . '/#mini-lab', 'primary' => true];
        } else {
            if ($liveHref !== '') {
                $cardLinks[] = ['label' => __('portfolio.print.live_link_label'), 'url' => $liveHref, 'primary' => true];
            }
            if ($repoHref !== '') {
                $cardLinks[] = ['label' => __('portfolio.print.repo_link_label'), 'url' => $repoHref, 'primary' => false];
            }
        }

        return [
            'num' => str_pad((string) $number, 2, '0', STR_PAD_LEFT),
            'badge' => $project['badge'][$locale] ?? $project['badge']['id'] ?? '',
            'year' => $project['year'] ?? '',
            'title' => $project['title'][$locale] ?? $project['title']['id'] ?? '',
            'hr_summary' => $project['hr_summary'][$locale] ?? $project['hr_summary']['id'] ?? '',
            'tech_summary' => $project['tech_summary'][$locale] ?? $project['tech_summary']['id'] ?? '',
            'impact' => $project['impact'][$locale] ?? $project['impact']['id'] ?? '',
            'stack' => $project['stack'] ?? [],
            'links' => $cardLinks,
        ];
    };

    $selfLinks = [
        ['label' => __('portfolio.print.live_link_label'), 'url' => $siteUrl, 'primary' => true],
    ];
    if (! empty($profile['repo_url'])) {
        $selfLinks[] = ['label' => __('portfolio.print.repo_link_label'), 'url' => $profile['repo_url'], 'primary' => false];
    }

    $allCaseStudies = [
        [
            'num' => '01',
            'badge' => $selfProject['badge'],
            'year' => $selfProject['year'],
            'title' => $selfProject['title'],
            'hr_summary' => $selfProject['hr_summary'],
            'tech_summary' => $selfProject['tech_summary'],
            'impact' => $selfProject['impact'],
            'stack' => $selfProject['stack'],
            'links' => $selfLinks,
        ],
    ];

    foreach (array_values($projects) as $idx => $project) {
        $allCaseStudies[] = $buildProjectCard($project, $idx + 2, $locale, $siteUrl);
    }

    $sheetTwoProjects = array_slice($allCaseStudies, 0, 2);
    $sheetThreeProjects = array_slice($allCaseStudies, 2, 2);
    $displaySiteHost = preg_replace('#^https?://#', '', $siteUrl);
@endphp

    <div class="print:hidden sticky top-0 z-40 border-b-2 border-[#141418] bg-[#FFFDF7] px-4 py-3">
        <div class="mx-auto flex max-w-[210mm] flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('portfolio.index') }}" class="pixel-btn pixel-btn-ghost text-[11px] py-1.5 px-3">
                    &lt;- {{ __('portfolio.print.toolbar_back') }}
                </a>
                <div class="inline-flex border-2 border-[#141418] bg-[#FFFDF7]">
                    <a href="{{ route('portfolio.print', ['lang' => 'id']) }}"
                       class="px-2.5 py-1.5 font-pixel text-[11px] {{ $locale === 'id' ? 'bg-[#D97706] text-[#141418]' : 'text-[#4A4A55] hover:bg-[#EFECE1]' }}">
                        ID
                    </a>
                    <a href="{{ route('portfolio.print', ['lang' => 'en']) }}"
                       class="border-l-2 border-[#141418] px-2.5 py-1.5 font-pixel text-[11px] {{ $locale === 'en' ? 'bg-[#D97706] text-[#141418]' : 'text-[#4A4A55] hover:bg-[#EFECE1]' }}">
                        EN
                    </a>
                </div>
            </div>

            <button type="button" onclick="window.print()" class="pixel-btn pixel-btn-primary text-[11px] py-1.5 px-4">
                {{ __('portfolio.print.toolbar_print') }}
            </button>
        </div>
        <p class="mx-auto mt-2 max-w-[210mm] font-mono text-[11px] text-[#4A4A55]">
            {{ __('portfolio.print.toolbar_hint') }}
        </p>
    </div>

    <main class="print-stage">
        {{-- SHEET 1: Profile, Interactive Web Access, Experience & Skills --}}
        <section class="a4-sheet">
            <div class="space-y-4">
                <header class="print-card border-2 border-[#141418] bg-[#F5F2E8] p-4 shadow-[4px_4px_0_#141418]">
                    <div class="flex items-start gap-4">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $profile['name'] ?? 'Profile Photo' }}"
                                 class="h-20 w-20 shrink-0 border-2 border-[#141418] object-cover">
                        @endif

                        <div class="min-w-0 flex-1">
                            <p class="font-pixel text-[10px] text-[#0D9488]">{{ __('portfolio.print.doc_tag') }}</p>
                            <h1 class="mt-1 font-pixel text-lg leading-tight text-[#141418]">{{ $profile['name'] ?? '' }}</h1>
                            <p class="mt-1 text-xs font-semibold text-[#141418]">
                                {{ $profile['role'][$locale] ?? $profile['role']['id'] ?? '' }}
                            </p>
                            <p class="mt-1 font-mono text-[11px] text-[#4A4A55]">
                                {{ $education['university'] ?? '' }} · {{ $education['major'][$locale] ?? $education['major']['id'] ?? '' }}
                                @if (! empty($education['gpa']))
                                    · {{ __('portfolio.print.gpa_label') }} {{ $education['gpa'] }}
                                @endif
                            </p>

                            <div class="mt-2.5 flex flex-wrap gap-x-4 gap-y-1 border-t border-[#141418]/25 pt-2 font-mono text-[10.5px]">
                                <a href="{{ $siteUrl }}" class="font-bold text-[#0D9488] underline">{{ $displaySiteHost }}</a>
                                @if (! empty($links['email']))
                                    <a href="mailto:{{ $links['email'] }}" class="text-[#141418] underline">{{ $links['email'] }}</a>
                                @endif
                                @if (! empty($links['github']))
                                    <a href="{{ $links['github'] }}" class="text-[#141418] underline">{{ preg_replace('#^https?://#', '', $links['github']) }}</a>
                                @endif
                                @if (! empty($links['linkedin']))
                                    <a href="{{ $links['linkedin'] }}" class="text-[#141418] underline">linkedin.com/in/bilal-achmad-84b43a274</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </header>

                <div class="print-card border-2 border-[#141418] bg-[#E6F4F1] p-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="font-pixel text-[10px] text-[#0D9488]">{{ __('portfolio.print.live_cta_eyebrow') }}</p>
                            <h2 class="mt-1 font-pixel text-sm text-[#141418]">{{ __('portfolio.print.live_cta_title') }}</h2>
                            <p class="mt-1 text-xs leading-relaxed text-[#4A4A55]">{{ __('portfolio.print.live_cta_desc') }}</p>
                        </div>
                        <a href="{{ $siteUrl }}" class="shrink-0 border-2 border-[#141418] bg-[#0D9488] px-3 py-1.5 font-mono text-xs font-bold text-white shadow-[3px_3px_0_#141418] underline">
                            {{ $siteUrl }}
                        </a>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2">
                        @foreach (__('portfolio.print.live_cta_features') as $feature)
                            <div class="border border-[#141418]/40 bg-[#FFFDF7] px-2.5 py-1.5 font-mono text-[10.5px] text-[#141418]">
                                &gt; {{ $feature }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-3.5">
                        <h2 class="border-b-2 border-[#141418] pb-1.5 font-pixel text-xs text-[#141418]">
                            {{ __('portfolio.print.section_work') }}
                        </h2>
                        <div class="mt-2.5 space-y-2.5">
                            @foreach ($workItems as $work)
                                <div>
                                    <p class="text-xs font-bold text-[#141418]">{{ $work['role'][$locale] ?? $work['role']['id'] }}</p>
                                    <p class="font-mono text-[10.5px] font-semibold text-[#0D9488]">{{ $work['company'][$locale] ?? $work['company']['id'] }}</p>
                                    <p class="font-mono text-[10px] text-[#4A4A55]">{{ $work['period'][$locale] ?? $work['period']['id'] }}</p>
                                    <ul class="mt-1.5 space-y-1 text-[11px] leading-snug text-[#4A4A55]">
                                        @foreach (($work['highlights'][$locale] ?? $work['highlights']['id'] ?? []) as $line)
                                            <li>· {{ $line }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-3.5">
                        <h2 class="border-b-2 border-[#141418] pb-1.5 font-pixel text-xs text-[#141418]">
                            {{ __('portfolio.print.section_org') }}
                        </h2>
                        <div class="mt-2.5 space-y-2.5">
                            @foreach ($orgItems as $org)
                                <div>
                                    <p class="text-xs font-bold text-[#141418]">{{ $org['role'][$locale] ?? $org['role']['id'] }}</p>
                                    <p class="font-mono text-[10.5px] font-semibold text-[#D97706]">{{ $org['organization'][$locale] ?? $org['organization']['id'] }}</p>
                                    <p class="font-mono text-[10px] text-[#4A4A55]">{{ $org['period'][$locale] ?? $org['period']['id'] }}</p>
                                    <ul class="mt-1.5 space-y-1 text-[11px] leading-snug text-[#4A4A55]">
                                        @foreach (($org['highlights'][$locale] ?? $org['highlights']['id'] ?? []) as $line)
                                            <li>· {{ $line }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-3.5">
                        <h2 class="border-b-2 border-[#141418] pb-1.5 font-pixel text-xs text-[#141418]">
                            {{ __('portfolio.print.section_skills') }}
                        </h2>
                        <div class="mt-2.5 space-y-2">
                            @foreach ($skills as $category => $items)
                                <div>
                                    <p class="font-mono text-[10.5px] font-bold text-[#0D9488]">{{ $category }}</p>
                                    <p class="text-[11px] leading-snug text-[#4A4A55]">{{ implode(' · ', $items) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-3.5">
                        <h2 class="border-b-2 border-[#141418] pb-1.5 font-pixel text-xs text-[#141418]">
                            {{ __('portfolio.print.section_certs') }}
                        </h2>
                        <ul class="mt-2.5 space-y-2">
                            @foreach ($certifications as $cert)
                                <li class="text-[11px] leading-snug">
                                    <span class="font-semibold text-[#141418]">{{ $cert['title'] }}</span>
                                    <span class="block font-mono text-[10px] text-[#4A4A55]">{{ $cert['issuer'] }} · {{ $cert['code'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <footer class="flex items-center justify-between border-t-2 border-[#141418] pt-2 font-mono text-[10px] text-[#4A4A55]">
                <span>{{ $profile['name'] ?? '' }} · {{ $siteUrl }}</span>
                <span>{{ __('portfolio.print.page_label') }} 1 / 3</span>
            </footer>
        </section>

        {{-- SHEET 2: Case Studies 01 & 02 --}}
        <section class="a4-sheet">
            <div class="space-y-4">
                <div class="border-b-2 border-[#141418] pb-2 flex items-center justify-between">
                    <h2 class="font-pixel text-xs text-[#0D9488]">{{ __('portfolio.print.section_projects_1') }}</h2>
                    <span class="font-mono text-[10.5px] text-[#4A4A55]">{{ $displaySiteHost }}</span>
                </div>

                @foreach ($sheetTwoProjects as $card)
                    <article class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-4 shadow-[4px_4px_0_#141418]">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="pixel-badge bg-[#F5F2E8] text-[#141418]">
                                {{ $card['num'] }} // {{ $card['badge'] }}
                            </span>
                            <span class="font-mono text-[11px] font-bold text-[#4A4A55]">{{ $card['year'] }}</span>
                        </div>

                        <h3 class="mt-2.5 font-pixel text-sm leading-snug text-[#141418]">{{ $card['title'] }}</h3>

                        <div class="mt-2.5 space-y-2">
                            <div>
                                <p class="font-mono text-[10px] font-bold uppercase text-[#4A4A55]">{{ __('portfolio.print.hr_impact_label') }}</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-[#4A4A55]">{{ $card['hr_summary'] }}</p>
                            </div>

                            <div class="border-l-4 border-[#0D9488] bg-[#F5F2E8] p-2.5">
                                <p class="font-mono text-[10px] font-bold uppercase text-[#0D9488]">{{ __('portfolio.print.tech_arch_label') }}</p>
                                <p class="mt-0.5 font-mono text-[11px] leading-relaxed text-[#141418]">{{ $card['tech_summary'] }}</p>
                            </div>
                        </div>

                        <p class="mt-2.5 text-xs font-semibold text-[#0D9488]">&gt; {{ $card['impact'] }}</p>

                        <div class="mt-2.5 flex flex-wrap gap-1.5">
                            @foreach ($card['stack'] as $tech)
                                <span class="border border-[#141418] bg-[#F5F2E8] px-2 py-0.5 font-mono text-[10.5px]">{{ $tech }}</span>
                            @endforeach
                        </div>

                        <div class="mt-3 space-y-1 border-t border-[#141418]/30 pt-2 font-mono text-[11px]">
                            @foreach ($card['links'] as $cardLink)
                                <div class="flex items-baseline gap-2">
                                    <span class="shrink-0 font-bold {{ $cardLink['primary'] ? 'text-[#0D9488]' : 'text-[#141418]' }}">{{ $cardLink['label'] }}:</span>
                                    <a href="{{ $cardLink['url'] }}" class="break-all text-[#141418] underline">{{ $cardLink['url'] }}</a>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>

            <footer class="flex items-center justify-between border-t-2 border-[#141418] pt-2 font-mono text-[10px] text-[#4A4A55]">
                <span>{{ $profile['name'] ?? '' }} · {{ $siteUrl }}</span>
                <span>{{ __('portfolio.print.page_label') }} 2 / 3</span>
            </footer>
        </section>

        {{-- SHEET 3: Case Studies 03 & 04, Tech Radar & Closing --}}
        <section class="a4-sheet">
            <div class="space-y-3">
                <div class="border-b-2 border-[#141418] pb-2 flex items-center justify-between">
                    <h2 class="font-pixel text-xs text-[#D97706]">{{ __('portfolio.print.section_projects_2') }}</h2>
                    <span class="font-mono text-[10.5px] text-[#4A4A55]">{{ $displaySiteHost }}</span>
                </div>

                @foreach ($sheetThreeProjects as $card)
                    <article class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-3.5 shadow-[4px_4px_0_#141418]">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="pixel-badge bg-[#F5F2E8] text-[#141418]">
                                {{ $card['num'] }} // {{ $card['badge'] }}
                            </span>
                            <span class="font-mono text-[11px] font-bold text-[#4A4A55]">{{ $card['year'] }}</span>
                        </div>

                        <h3 class="mt-2 font-pixel text-[13px] leading-snug text-[#141418]">{{ $card['title'] }}</h3>

                        <div class="mt-2 space-y-1.5">
                            <p class="text-[11.5px] leading-snug text-[#4A4A55]">
                                <strong class="text-[#141418]">{{ __('portfolio.print.hr_impact_label') }}:</strong> {{ $card['hr_summary'] }}
                            </p>
                            <div class="border-l-4 border-[#0D9488] bg-[#F5F2E8] px-2.5 py-2">
                                <p class="font-mono text-[10.5px] leading-snug text-[#141418]">{{ $card['tech_summary'] }}</p>
                            </div>
                        </div>

                        <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($card['stack'] as $tech)
                                    <span class="border border-[#141418] bg-[#F5F2E8] px-1.5 py-0.5 font-mono text-[10px]">{{ $tech }}</span>
                                @endforeach
                            </div>
                            <span class="font-mono text-[10.5px] font-semibold text-[#0D9488]">&gt; {{ $card['impact'] }}</span>
                        </div>

                        <div class="mt-2 space-y-0.5 border-t border-[#141418]/30 pt-1.5 font-mono text-[10.5px]">
                            @foreach ($card['links'] as $cardLink)
                                <div class="flex items-baseline gap-2">
                                    <span class="shrink-0 font-bold {{ $cardLink['primary'] ? 'text-[#0D9488]' : 'text-[#141418]' }}">{{ $cardLink['label'] }}:</span>
                                    <a href="{{ $cardLink['url'] }}" class="break-all text-[#141418] underline">{{ $cardLink['url'] }}</a>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endforeach

                <div class="print-card border-2 border-[#141418] bg-[#FFFDF7] p-3">
                    <h2 class="font-pixel text-xs text-[#141418]">{{ __('portfolio.print.section_radar') }}</h2>
                    <div class="mt-2 grid grid-cols-3 gap-2.5">
                        @foreach (array_slice($radarPosts, 0, 3) as $post)
                            <div class="border border-[#141418] bg-[#F5F2E8] p-2">
                                <p class="font-mono text-[9.5px] text-[#4A4A55]">{{ $post['reading_minutes'] }} {{ __('portfolio.radar.min_read') }}</p>
                                <p class="mt-1 font-pixel text-[10.5px] leading-snug text-[#141418]">{{ $post['title'] }}</p>
                                <a href="{{ $siteUrl }}/radar/{{ $post['slug'] }}" class="mt-1.5 block break-all font-mono text-[9.5px] text-[#0D9488] underline">
                                    {{ $siteUrl }}/radar/{{ $post['slug'] }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="print-card border-2 border-[#141418] bg-[#F5F2E8] px-3.5 py-2.5 flex items-center justify-between gap-3">
                    <p class="text-[11px] font-medium leading-snug text-[#141418]">
                        {{ __('portfolio.print.closing_note') }}
                    </p>
                    <div class="shrink-0 text-right font-mono text-[10.5px]">
                        <a href="{{ $siteUrl }}" class="block font-bold text-[#0D9488] underline">{{ $siteUrl }}</a>
                        @if (! empty($links['email']))
                            <a href="mailto:{{ $links['email'] }}" class="block text-[#141418] underline">{{ $links['email'] }}</a>
                        @endif
                    </div>
                </div>
            </div>

            <footer class="flex items-center justify-between border-t-2 border-[#141418] pt-2 font-mono text-[10px] text-[#4A4A55]">
                <span>{{ $profile['name'] ?? '' }} · {{ $siteUrl }}</span>
                <span>{{ __('portfolio.print.page_label') }} 3 / 3</span>
            </footer>
        </section>
    </main>
</body>
</html>
