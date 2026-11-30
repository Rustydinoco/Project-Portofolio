<section id="mini-lab"
         class="mx-auto max-w-6xl px-4 py-14 sm:px-6 border-t-2 border-[#141418]"
         x-data="urlShortenerLab('{{ route('api.lab.shorten') }}', '{{ route('api.lab.stats') }}')">
    <div>
        <p class="font-[var(--font-pixel)] text-xs text-[#D97706]">{{ __('portfolio.lab.eyebrow') }}</p>
        <h2 class="mt-2 font-[var(--font-pixel)] text-xl sm:text-2xl text-[#141418]">{{ __('portfolio.lab.heading') }}</h2>
        <p class="mt-2 max-w-3xl text-sm text-[#4A4A55]">{{ __('portfolio.lab.subheading') }}</p>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="pixel-card p-5">
                <form @submit.prevent="shorten" class="space-y-4">
                    <div>
                        <label for="lab-url" class="block font-[var(--font-pixel)] text-[11px] text-[#141418]">
                            {{ __('portfolio.lab.url_label') }}
                        </label>
                        <input id="lab-url"
                               type="url"
                               required
                               x-model="url"
                               placeholder="https://laravel.com/docs"
                               class="pixel-input mt-2">
                    </div>

                    <div>
                        <label for="lab-alias" class="block font-[var(--font-pixel)] text-[11px] text-[#141418]">
                            {{ __('portfolio.lab.alias_label') }}
                        </label>
                        <input id="lab-alias"
                               type="text"
                               x-model="alias"
                               placeholder="recruiter-demo"
                               class="pixel-input mt-2">
                    </div>

                    <template x-if="errorMessage">
                        <div class="border-2 border-[#DC2626] bg-[#FEE2E2] p-3 font-[var(--font-mono)] text-xs text-[#7F1D1D]" x-text="errorMessage"></div>
                    </template>

                    <button type="submit" :disabled="submitting" class="pixel-btn pixel-btn-primary w-full">
                        <span x-text="submitting ? '{{ __('portfolio.lab.submitting') }}' : '{{ __('portfolio.lab.submit') }}'"></span>
                    </button>
                </form>

                <template x-if="createdLink">
                    <div class="mt-5 border-2 border-[#141418] bg-[#F5F2E8] p-4">
                        <p class="font-[var(--font-pixel)] text-[10px] text-[#0D9488]">{{ __('portfolio.lab.created_label') }}</p>
                        <p class="mt-1 break-all font-[var(--font-mono)] text-sm font-bold text-[#141418]" x-text="createdLink.short_url"></p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <a :href="createdLink.short_url" target="_blank" rel="noopener noreferrer" class="pixel-btn pixel-btn-amber text-[11px] py-1.5 px-3">
                                {{ __('portfolio.lab.open_test') }} -&gt;
                            </a>
                            <button type="button" @click="copyUrl(createdLink.short_url)" class="pixel-btn pixel-btn-ghost text-[11px] py-1.5 px-3">
                                <span x-text="copied ? '{{ __('portfolio.lab.copied') }}' : '{{ __('portfolio.lab.copy') }}'"></span>
                            </button>
                        </div>
                    </div>
                </template>

                <p class="mt-4 text-xs leading-relaxed text-[#4A4A55]">
                    {{ __('portfolio.lab.privacy_note') }}
                </p>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="pixel-card p-5">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-[#141418] pb-3">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 bg-[#16A34A] pixel-led-live"></span>
                        <h3 class="font-[var(--font-pixel)] text-xs text-[#141418]">{{ __('portfolio.lab.monitor_title') }}</h3>
                    </div>
                    <button type="button" @click="fetchStats" class="pixel-btn pixel-btn-ghost text-[10px] py-1 px-2.5">
                        {{ __('portfolio.lab.refresh') }}
                    </button>
                </div>

                <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-3">
                        <p class="font-[var(--font-mono)] text-[11px] text-[#4A4A55]">{{ __('portfolio.lab.total_clicks') }}</p>
                        <p class="mt-1 font-[var(--font-pixel)] text-xl text-[#0D9488]" x-text="stats.total_clicks"></p>
                    </div>
                    <div class="border-2 border-[#141418] bg-[#F5F2E8] p-3">
                        <p class="font-[var(--font-mono)] text-[11px] text-[#4A4A55]">{{ __('portfolio.lab.active_links') }}</p>
                        <p class="mt-1 font-[var(--font-pixel)] text-xl text-[#141418]" x-text="stats.links.length"></p>
                    </div>
                    <div class="col-span-2 sm:col-span-1 border-2 border-[#141418] bg-[#F5F2E8] p-3">
                        <p class="font-[var(--font-mono)] text-[11px] text-[#4A4A55]">POLLING</p>
                        <p class="mt-1 font-[var(--font-pixel)] text-sm text-[#D97706]">LIVE · 5S</p>
                    </div>
                </div>

                <div class="mt-5">
                    <div class="overflow-x-auto border-2 border-[#141418]">
                        <table class="w-full text-left font-[var(--font-mono)] text-xs">
                            <thead class="border-b-2 border-[#141418] bg-[#EFECE1]">
                                <tr>
                                    <th class="px-3 py-2">CODE</th>
                                    <th class="px-3 py-2">TARGET</th>
                                    <th class="px-3 py-2 text-right">CLICKS</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#141418]/20 bg-[#FFFDF7]">
                                <template x-for="link in stats.links" :key="link.code">
                                    <tr>
                                        <td class="px-3 py-2 font-bold">
                                            <a :href="link.short_url" target="_blank" rel="noopener noreferrer" class="text-[#0D9488] underline" x-text="'/s/' + link.code"></a>
                                        </td>
                                        <td class="px-3 py-2 max-w-[200px] truncate text-[#4A4A55]" x-text="link.target_url"></td>
                                        <td class="px-3 py-2 text-right font-bold" x-text="link.click_count"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="font-[var(--font-pixel)] text-[11px] text-[#141418]">{{ __('portfolio.lab.recent_clicks') }}</p>
                    <template x-if="stats.recent_clicks.length === 0">
                        <p class="mt-2 text-xs text-[#4A4A55]">{{ __('portfolio.lab.no_clicks') }}</p>
                    </template>
                    <ul class="mt-2 space-y-1.5 font-[var(--font-mono)] text-xs" x-show="stats.recent_clicks.length > 0">
                        <template x-for="(click, idx) in stats.recent_clicks.slice(0, 6)" :key="idx">
                            <li class="flex flex-wrap items-center justify-between gap-2 border border-[#141418]/30 bg-[#F5F2E8] px-3 py-1.5">
                                <span>
                                    <strong class="text-[#0D9488]" x-text="'/s/' + click.code"></strong>
                                    <span class="text-[#4A4A55]" x-text="` · ${click.device_type} / ${click.browser}`"></span>
                                </span>
                                <span class="text-[11px] text-[#4A4A55]" x-text="formatTime(click.clicked_at)"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
