<div class="pixel-pet-stage pointer-events-none fixed inset-x-0 bottom-0 z-30 h-20 overflow-x-hidden"
     x-data="pixelPet()">
    <div x-ref="walker"
         class="absolute bottom-1 will-change-transform"
         style="transform: translate3d(24px, 0, 0)">
        <button type="button"
                @click="pet()"
                @keydown.enter.prevent="pet()"
                @keydown.space.prevent="pet()"
                aria-label="Pixel Pet Companion"
                title="Click to pet!"
                class="pointer-events-auto relative block cursor-pointer select-none focus:outline-none">
            <svg viewBox="0 0 9 8"
                 x-show="showHeart"
                 x-cloak
                 aria-hidden="true"
                 class="pixel-heart-pop pointer-events-none absolute -top-5 left-1/2 h-4 w-4 -translate-x-1/2">
                <rect x="1" y="1" width="2" height="2" fill="#DC2626"/>
                <rect x="6" y="1" width="2" height="2" fill="#DC2626"/>
                <rect x="0" y="2" width="9" height="2" fill="#DC2626"/>
                <rect x="1" y="4" width="7" height="1" fill="#DC2626"/>
                <rect x="2" y="5" width="5" height="1" fill="#DC2626"/>
                <rect x="3" y="6" width="3" height="1" fill="#DC2626"/>
                <rect x="4" y="7" width="1" height="1" fill="#DC2626"/>
            </svg>

            <div :style="`transform: scaleX(${dir})`"
                 :class="{ 'pixel-pet-hop': state === 'hop' }">
                {{-- Sitting Sprite --}}
                <svg viewBox="0 0 16 16"
                     x-show="state === 'sit'"
                     x-cloak
                     aria-hidden="true"
                     class="pixel-canvas h-10 w-10 drop-shadow-[2px_2px_0_rgba(20,20,24,0.35)]">
                    {{-- Ears --}}
                    <rect x="4" y="2" width="2" height="2" fill="#141418"/>
                    <rect x="10" y="2" width="2" height="2" fill="#141418"/>
                    <rect x="5" y="3" width="1" height="1" fill="#D97706"/>
                    <rect x="10" y="3" width="1" height="1" fill="#D97706"/>
                    {{-- Head outline & coat --}}
                    <rect x="4" y="4" width="8" height="5" fill="#141418"/>
                    <rect x="5" y="4" width="6" height="4" fill="#F59E0B"/>
                    {{-- Eyes & nose --}}
                    <rect x="6" y="5" width="1" height="2" fill="#141418"/>
                    <rect x="10" y="5" width="1" height="2" fill="#141418"/>
                    <rect x="8" y="6" width="1" height="1" fill="#141418"/>
                    {{-- Teal collar --}}
                    <rect x="5" y="8" width="6" height="1" fill="#0D9488"/>
                    {{-- Sitting body --}}
                    <rect x="4" y="9" width="7" height="5" fill="#141418"/>
                    <rect x="5" y="9" width="5" height="4" fill="#D97706"/>
                    <rect x="6" y="10" width="3" height="3" fill="#FFFDF7"/>
                    {{-- Curled tail --}}
                    <rect x="1" y="9" width="2" height="4" fill="#141418"/>
                    <rect x="2" y="12" width="2" height="2" fill="#F59E0B"/>
                    <rect x="1" y="9" width="1" height="3" fill="#F59E0B"/>
                    {{-- Tucked paws --}}
                    <rect x="5" y="13" width="2" height="2" fill="#FFFDF7"/>
                    <rect x="9" y="13" width="2" height="2" fill="#FFFDF7"/>
                    <rect x="4" y="14" width="8" height="1" fill="#141418"/>
                </svg>

                {{-- Walking / Hopping Frame 0 --}}
                <svg viewBox="0 0 16 16"
                     x-show="state !== 'sit' && frame === 0"
                     aria-hidden="true"
                     class="pixel-canvas h-10 w-10 drop-shadow-[2px_2px_0_rgba(20,20,24,0.35)]">
                    {{-- Ears --}}
                    <rect x="8" y="2" width="2" height="2" fill="#141418"/>
                    <rect x="12" y="2" width="2" height="2" fill="#141418"/>
                    <rect x="9" y="3" width="1" height="1" fill="#D97706"/>
                    <rect x="12" y="3" width="1" height="1" fill="#D97706"/>
                    {{-- Head --}}
                    <rect x="7" y="4" width="8" height="5" fill="#141418"/>
                    <rect x="8" y="4" width="6" height="4" fill="#F59E0B"/>
                    <rect x="10" y="5" width="1" height="2" fill="#141418"/>
                    <rect x="13" y="5" width="1" height="2" fill="#141418"/>
                    <rect x="12" y="7" width="1" height="1" fill="#FFFDF7"/>
                    {{-- Teal collar --}}
                    <rect x="8" y="8" width="5" height="1" fill="#0D9488"/>
                    {{-- Tail up --}}
                    <rect x="1" y="6" width="2" height="3" fill="#141418"/>
                    <rect x="2" y="6" width="1" height="3" fill="#F59E0B"/>
                    <rect x="3" y="8" width="2" height="2" fill="#D97706"/>
                    {{-- Body --}}
                    <rect x="3" y="9" width="9" height="4" fill="#141418"/>
                    <rect x="4" y="9" width="7" height="3" fill="#D97706"/>
                    <rect x="6" y="10" width="4" height="2" fill="#FFFDF7"/>
                    {{-- Walking legs stride A --}}
                    <rect x="3" y="13" width="2" height="2" fill="#141418"/>
                    <rect x="4" y="13" width="1" height="2" fill="#FFFDF7"/>
                    <rect x="10" y="13" width="2" height="2" fill="#141418"/>
                    <rect x="11" y="13" width="1" height="2" fill="#FFFDF7"/>
                </svg>

                {{-- Walking / Hopping Frame 1 --}}
                <svg viewBox="0 0 16 16"
                     x-show="state !== 'sit' && frame === 1"
                     x-cloak
                     aria-hidden="true"
                     class="pixel-canvas h-10 w-10 drop-shadow-[2px_2px_0_rgba(20,20,24,0.35)]">
                    {{-- Ears --}}
                    <rect x="8" y="2" width="2" height="2" fill="#141418"/>
                    <rect x="12" y="2" width="2" height="2" fill="#141418"/>
                    <rect x="9" y="3" width="1" height="1" fill="#D97706"/>
                    <rect x="12" y="3" width="1" height="1" fill="#D97706"/>
                    {{-- Head --}}
                    <rect x="7" y="4" width="8" height="5" fill="#141418"/>
                    <rect x="8" y="4" width="6" height="4" fill="#F59E0B"/>
                    <rect x="10" y="5" width="1" height="2" fill="#141418"/>
                    <rect x="13" y="5" width="1" height="2" fill="#141418"/>
                    <rect x="12" y="7" width="1" height="1" fill="#FFFDF7"/>
                    {{-- Teal collar --}}
                    <rect x="8" y="8" width="5" height="1" fill="#0D9488"/>
                    {{-- Tail down --}}
                    <rect x="1" y="7" width="2" height="3" fill="#141418"/>
                    <rect x="2" y="7" width="1" height="2" fill="#F59E0B"/>
                    <rect x="3" y="9" width="2" height="2" fill="#D97706"/>
                    {{-- Body --}}
                    <rect x="3" y="9" width="9" height="4" fill="#141418"/>
                    <rect x="4" y="9" width="7" height="3" fill="#D97706"/>
                    <rect x="6" y="10" width="4" height="2" fill="#FFFDF7"/>
                    {{-- Walking legs stride B --}}
                    <rect x="5" y="13" width="2" height="2" fill="#141418"/>
                    <rect x="5" y="13" width="1" height="2" fill="#FFFDF7"/>
                    <rect x="8" y="13" width="2" height="2" fill="#141418"/>
                    <rect x="9" y="13" width="1" height="2" fill="#FFFDF7"/>
                </svg>
            </div>
        </button>
    </div>
</div>
