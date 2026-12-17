{{-- Elemento 2: Manchete Principal Centralizada --}}
<section class="pt-4 pb-8 sm:pt-6 sm:pb-10 border-b border-zinc-200 dark:border-zinc-800 text-center transition-colors">
    <div class="max-w-5xl mx-auto px-2">

        {{-- Categoria / Chapéu (Raleway Extra-Bold) + Ícone de compartilhar --}}
        <div class="inline-flex items-center justify-center gap-2 mb-3">
            <a href="#"
                class="font-raleway text-sm sm:text-[15px] font-extrabold text-[#0073E6] dark:text-sky-400 hover:underline">
                Polícia
            </a>

            <button type="button"
                class="text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 transition-colors cursor-pointer"
                title="Compartilhar notícia" aria-label="Compartilhar notícia">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <circle cx="18" cy="5" r="2.5" />
                    <circle cx="6" cy="12" r="2.5" />
                    <circle cx="18" cy="19" r="2.5" />
                    <line x1="8.3" y1="13.2" x2="15.7" y2="17.8" />
                    <line x1="15.7" y1="6.2" x2="8.3" y2="10.8" />
                </svg>
            </button>
        </div>

        {{-- Título Principal (Playfair Display) --}}
        <h1 class="font-editorial text-4xl sm:text-5xl lg:text-[58px] font-bold tracking-[-0.02em] leading-[1.08]">
            <a href="#"
                class="text-zinc-900 dark:text-zinc-100 hover:opacity-85 transition-opacity dark:brightness-125">
                Júlio César nega conversa com Sílvio Mendes sobre filiação ao PSD
            </a>
        </h1>

        {{-- Descrição / Linha fina (Raleway Extra-Bold) --}}
        <p
            class="mt-3.5 sm:mt-4 font-raleway text-sm sm:text-[16px] font-normal text-zinc-600 dark:text-zinc-300 max-w-3xl mx-auto leading-snug">
            "Eu fui lá tratar de assuntos administrativos, de conquistas e trabalhos que estamos realizando", disse.
        </p>

    </div>
</section>
