{{-- Banner de anúncio responsivo: 970x90 (desktop), 728x90 (tablet), 320x50 (mobile) --}}
<div class="w-full pt-6 pb-2">
    <div class="max-w-6xl mx-auto px-4 flex justify-center">
        {{-- Mobile (320x50) --}}
        <div
            class="md:hidden w-[320px] h-[50px] max-w-full bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 flex items-center justify-center overflow-hidden">
            {{-- Cole aqui o código do Google Ads (320x50) --}}
            <span class="text-xs text-zinc-400 dark:text-zinc-600">
                Ads • 320×50
            </span>
        </div>

        {{-- Tablet (728x90) --}}
        <div
            class="hidden md:flex lg:hidden w-[728px] h-[90px] max-w-full bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 items-center justify-center overflow-hidden">
            {{-- Cole aqui o código do Google Ads (728x90) --}}
            <span class="text-xs text-zinc-400 dark:text-zinc-600">
                Ads • 728×90
            </span>
        </div>

        {{-- Desktop Largo (970x90 - Large Leaderboard) --}}
        <div
            class="hidden lg:flex w-[970px] h-[90px] max-w-full bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 items-center justify-center overflow-hidden">
            {{-- Cole aqui o código do Google Ads (970x90) --}}
            <span class="text-xs text-zinc-400 dark:text-zinc-600">
                Ads • 970×90
            </span>
        </div>
    </div>
</div>
