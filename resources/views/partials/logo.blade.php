{{-- Logo TaQuente (SVG inline + nome). Uso: @include('partials.logo', ['class' => 'h-10']) --}}
<span class="inline-flex items-center gap-3 {{ $wrapperClass ?? '' }}">
    <svg class="{{ $class ?? 'h-10' }} w-auto shrink-0" viewBox="0 0 360 150" aria-hidden="true">
        <path d="M88 132 A92 92 0 0 1 272 132 Z" fill="#FFD27A" />
        <path d="M104 132 A76 76 0 0 1 256 132 Z" fill="#FFC15E" opacity="0.55" />
        <g stroke="#2F6B5A" stroke-width="12" stroke-linecap="round" stroke-linejoin="round" fill="none">
            <path d="M122 130 V52" />
            <path d="M122 104 Q104 104 104 88 V76" />
            <path d="M122 92 Q140 92 140 78 V68" />
        </g>
        <rect x="216" y="108" width="40" height="24" rx="3" fill="#28476E" />
        <polygon points="214,110 236,92 258,110" fill="#28476E" stroke="#28476E" stroke-width="4"
            stroke-linejoin="round" />
        <rect x="234" y="76" width="4" height="16" rx="2" fill="#28476E" />
        <rect x="229" y="81" width="14" height="4" rx="2" fill="#28476E" />
        <path d="M231 132 V122 a5 5 0 0 1 10 0 V132 Z" fill="#FFD27A" />
        <rect x="298" y="112" width="6" height="20" rx="3" fill="#7A5A42" />
        <circle cx="301" cy="104" r="15" fill="#3E8A6E" />
        <circle cx="289" cy="112" r="10" fill="#3E8A6E" />
        <circle cx="313" cy="112" r="10" fill="#3E8A6E" />
        <path
            d="M0 132 C80 120 140 128 180 126 C240 122 300 116 360 124 L360 140 C300 134 240 140 180 138 C120 136 60 144 0 140 Z"
            class="fill-[#FFD27A] dark:fill-white transition-colors" />
    </svg>
    <span
        class="{{ $textClass ?? 'text-3xl sm:text-[44px]' }} font-semibold leading-none tracking-tight text-[#1F3A5F] dark:text-white transition-colors"
        style="font-family: 'Fredoka', sans-serif;">ta<span class="text-[#C4501A]">quente</span></span>
</span>
