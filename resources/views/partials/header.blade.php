<header class="w-full bg-white dark:bg-zinc-950 border-b border-[#D5E3F3] dark:border-zinc-800 transition-colors">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">

        <a href="{{ route('home') }}" aria-label="TaQuente — página inicial">
            @include('partials.logo')
        </a>

        <div class="flex items-center gap-2.5">

            {{-- Busca (desktop) --}}
            <form action="{{ Route::has('search') ? route('search') : '#' }}" method="GET" role="search"
                class="hidden md:flex items-center gap-2.5 h-11 w-60 px-4 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 transition-colors">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-3.5-3.5" />
                </svg>
                <input type="search" name="q" placeholder="Buscar notícias"
                    class="w-full bg-transparent text-sm font-semibold placeholder:text-[#1F3A5F]/70 dark:placeholder:text-zinc-400 focus:outline-none">
            </form>

            {{-- Busca (celular) --}}
            <button type="button" id="mobile-search-toggle" aria-label="Buscar" aria-expanded="false"
                aria-controls="mobile-search-bar"
                class="md:hidden w-11 h-11 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 flex items-center justify-center hover:text-[#C4501A] cursor-pointer transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-3.5-3.5" />
                </svg>
            </button>

            {{-- Redes sociais (troque os # pelos seus links) --}}
            <a href="#" aria-label="Instagram"
                class="w-11 h-11 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 flex items-center justify-center hover:text-[#C4501A] transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="5" />
                    <circle cx="12" cy="12" r="4" />
                    <circle cx="17.5" cy="6.5" r="0.5" />
                </svg>
            </a>
            <a href="#" aria-label="Facebook"
                class="hidden sm:flex w-11 h-11 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 items-center justify-center hover:text-[#C4501A] transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z" />
                </svg>
            </a>
            <a href="#" aria-label="YouTube"
                class="hidden sm:flex w-11 h-11 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 items-center justify-center hover:text-[#C4501A] transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="5" width="20" height="14" rx="4" />
                    <path d="M10 9l5 3-5 3z" />
                </svg>
            </a>
            <a href="#" aria-label="WhatsApp"
                class="hidden sm:flex w-11 h-11 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 items-center justify-center hover:text-[#C4501A] transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 18.8L4 20z" />
                </svg>
            </a>

            {{-- Último botão: alternar Dark / Light --}}
            <button type="button" id="theme-toggle" aria-label="Alternar tema claro e escuro"
                class="w-11 h-11 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-amber-300 flex items-center justify-center hover:text-[#C4501A] cursor-pointer transition-colors">
                {{-- Lua (modo claro) --}}
                <svg class="w-5 h-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                </svg>
                {{-- Sol (modo escuro) --}}
                <svg class="w-5 h-5 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2" />
                    <path d="M12 20v2" />
                    <path d="m4.93 4.93 1.41 1.41" />
                    <path d="m17.66 17.66 1.41 1.41" />
                    <path d="M2 12h2" />
                    <path d="M20 12h2" />
                    <path d="m6.34 17.66-1.41 1.41" />
                    <path d="m19.07 4.93-1.41 1.41" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Barra de busca expansível (celular) --}}
    <div id="mobile-search-bar"
        class="hidden md:hidden px-4 pb-3 border-t border-[#D5E3F3]/60 dark:border-zinc-800/80 pt-2.5">
        <form action="{{ Route::has('search') ? route('search') : '#' }}" method="GET" role="search"
            class="flex items-center gap-2.5 h-11 w-full px-4 rounded-full bg-[#EAF2FB] dark:bg-zinc-900 text-[#1F3A5F] dark:text-zinc-200 transition-colors">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-3.5-3.5" />
            </svg>
            <input id="mobile-search-input" type="search" name="q" placeholder="Buscar notícias"
                class="w-full bg-transparent text-sm font-semibold placeholder:text-[#1F3A5F]/70 dark:placeholder:text-zinc-400 focus:outline-none">
        </form>
    </div>

    {{-- Menu de editorias (show_on_home) --}}
    <nav class="border-t border-[#D5E3F3] dark:border-zinc-800 transition-colors" aria-label="Editorias">
        <div
            class="max-w-6xl mx-auto px-4 flex items-center gap-6 sm:gap-8 overflow-x-auto text-sm font-bold uppercase tracking-wider text-[#1F3A5F] dark:text-zinc-200">

            <a href="{{ route('home') }}"
                class="py-3.5 whitespace-nowrap border-b-2 border-transparent hover:text-[#C4501A]">
                Capa
            </a>

            @foreach ($menuCategories ?? [] as $category)
                {{-- A cor da editoria (campo color) vira o sublinhado ao passar o mouse --}}
                <a href="{{ route('categories.show', $category->slug) }}"
                    style="--c: {{ $category->color ?? '#C4501A' }};"
                    class="py-3.5 whitespace-nowrap border-b-2 border-transparent hover:border-[color:var(--c)] hover:text-[#C4501A]">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    </nav>
</header>
