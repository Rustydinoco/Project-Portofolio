<section id="tech-radar"
         class="mx-auto max-w-6xl px-4 py-14 sm:px-6 border-t-2 border-[#141418]"
         x-data="techRadarBoard(@js($radarPosts), @js($reactedSlugs))">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <p class="font-[var(--font-pixel)] text-xs text-[#0D9488]">{{ __('portfolio.radar.eyebrow') }}</p>
            <h2 class="mt-2 font-[var(--font-pixel)] text-xl sm:text-2xl text-[#141418]">{{ __('portfolio.radar.heading') }}</h2>
            <p class="mt-2 max-w-2xl text-sm text-[#4A4A55]">{{ __('portfolio.radar.subheading') }}</p>
        </div>

        <div class="w-full md:w-72">
            <input type="search"
                   x-model="search"
                   placeholder="{{ __('portfolio.radar.search_placeholder') }}"
                   class="pixel-input">
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        <button type="button"
                @click="activeTag = ''"
                :class="activeTag === '' ? 'bg-[#141418] text-white' : 'bg-[#FFFDF7] text-[#141418]'"
                class="pixel-badge cursor-pointer">
            {{ __('portfolio.radar.all_tags') }}
        </button>
        @foreach ($radarTags as $tag)
            <button type="button"
                    @click="activeTag = activeTag === '{{ $tag }}' ? '' : '{{ $tag }}'"
                    :class="activeTag === '{{ $tag }}' ? 'bg-[#0D9488] text-white' : 'bg-[#FFFDF7] text-[#141418]'"
                    class="pixel-badge cursor-pointer">
                #{{ $tag }}
            </button>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-3">
        <template x-for="post in filteredPosts" :key="post.slug">
            <article class="pixel-card pixel-card-interactive flex flex-col justify-between p-5">
                <div>
                    <div class="flex items-center justify-between gap-2 font-[var(--font-mono)] text-[11px] text-[#4A4A55]">
                        <span x-text="post.date"></span>
                        <span x-text="`${post.reading_minutes} {{ __('portfolio.radar.min_read') }}`"></span>
                    </div>

                    <h3 class="mt-3 font-[var(--font-pixel)] text-sm leading-snug text-[#141418]" x-text="post.title"></h3>

                    <p class="mt-3 text-sm leading-relaxed text-[#4A4A55]" x-text="post.summary"></p>

                    <div class="mt-4 flex flex-wrap gap-1.5">
                        <template x-for="tag in post.tags" :key="tag">
                            <span class="border border-[#141418] bg-[#F5F2E8] px-2 py-0.5 font-[var(--font-mono)] text-[11px]" x-text="'#' + tag"></span>
                        </template>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between gap-2 border-t-2 border-[#141418] pt-4">
                    <a :href="`/radar/${post.slug}`" class="pixel-btn pixel-btn-ghost text-[11px] py-1.5 px-3">
                        {{ __('portfolio.radar.read_more') }} -&gt;
                    </a>

                    <button type="button"
                            @click="react(post.slug)"
                            :disabled="hasReacted(post.slug)"
                            :class="hasReacted(post.slug) ? 'bg-[#FEF3C7] text-[#78350F]' : 'bg-[#FFFDF7] text-[#141418] hover:bg-[#EFECE1]'"
                            class="inline-flex items-center gap-1.5 border-2 border-[#141418] px-2.5 py-1.5 font-[var(--font-mono)] text-xs font-bold cursor-pointer">
                        <span aria-hidden="true">★</span>
                        <span x-text="post.insightful_count"></span>
                    </button>
                </div>
            </article>
        </template>
    </div>

    <template x-if="filteredPosts.length === 0">
        <div class="mt-8 pixel-card p-6 text-center text-sm text-[#4A4A55]">
            {{ __('portfolio.radar.empty') }}
        </div>
    </template>
</section>
