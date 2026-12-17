{{-- Footer do Portal TaQuente (usando a mesma logo e paleta do header, com o "Ta" em branco) --}}
<footer
    class="mt-10 w-full bg-[#1F3A5F] dark:bg-zinc-950 border-t border-[#D5E3F3]/30 dark:border-zinc-800 text-white transition-colors">
    <div class="max-w-6xl mx-auto px-4 py-7">

        {{-- Linha superior: Logo + Redes Sociais --}}
        <div
            class="flex flex-col sm:flex-row items-center justify-between gap-4 pb-6 border-b border-white/15 dark:border-zinc-800">
            {{-- Logo oficial do header com o "Ta" forçado em branco --}}
            <a href="{{ route('home') }}" aria-label="TaQuente — página inicial"
                class="inline-flex items-center hover:opacity-90 transition-opacity [&_.text-\[\#1F3A5F\]]:!text-white [&_svg_text[fill='#1F3A5F']]:!fill-white [&_path[fill='#1F3A5F']]:!fill-white">
                @include('partials.logo')
            </a>

            {{-- Ícones de redes sociais (mesmo estilo redondo do header) --}}
            <div class="flex items-center gap-2.5">
                <a href="#" aria-label="Instagram"
                    class="w-10 h-10 rounded-full bg-white/10 dark:bg-zinc-900 text-white dark:text-zinc-200 flex items-center justify-center hover:bg-[#C4501A] dark:hover:bg-[#C4501A] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="0.5" />
                    </svg>
                </a>
                <a href="#" aria-label="Facebook"
                    class="w-10 h-10 rounded-full bg-white/10 dark:bg-zinc-900 text-white dark:text-zinc-200 flex items-center justify-center hover:bg-[#C4501A] dark:hover:bg-[#C4501A] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z" />
                    </svg>
                </a>
                <a href="#" aria-label="YouTube"
                    class="w-10 h-10 rounded-full bg-white/10 dark:bg-zinc-900 text-white dark:text-zinc-200 flex items-center justify-center hover:bg-[#C4501A] dark:hover:bg-[#C4501A] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="4" />
                        <path d="M10 9l5 3-5 3z" />
                    </svg>
                </a>
                <a href="#" aria-label="WhatsApp"
                    class="w-10 h-10 rounded-full bg-white/10 dark:bg-zinc-900 text-white dark:text-zinc-200 flex items-center justify-center hover:bg-[#C4501A] dark:hover:bg-[#C4501A] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 18.8L4 20z" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Linha inferior: Direitos autorais centralizados + Crédito à direita --}}
        <div class="relative pt-5 flex flex-col items-center gap-3 text-center">
            <p class="font-raleway text-[11px] sm:text-xs text-white/85 dark:text-zinc-300 leading-relaxed max-w-2xl">
                &copy; {{ date('Y') }} TaQuente — Todos os direitos reservados.<br>
                É proibida a reprodução do conteúdo desta página em qualquer meio de comunicação, eletrônico ou
                impresso, sem autorização escrita do TaQuente.
            </p>

            <p class="font-raleway text-[11px] text-white/75 dark:text-zinc-400 md:absolute md:right-0 md:bottom-0">
                Desenvolvido por <a href="#"
                    class="font-bold text-white hover:text-[#C4501A] transition-colors">jotahtsx</a>
            </p>
        </div>

    </div>
</footer>
