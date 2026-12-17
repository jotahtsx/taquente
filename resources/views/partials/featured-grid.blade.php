{{--
    Destaques (igual ao GP1):
    - A altura do bloco vem do card da ESQUERDA (foto 4:5).
    - A coluna da direita fica "solta" (absolute) e divide essa altura em 2 cards iguais.
    - Os 3 cards têm o MESMO bloco de texto (100px) e a MESMA categoria (h-5),
      então o fim da foto, o título, a descrição e a divisória do card da esquerda
      ficam na mesma linha do 2º card da direita.
--}}
<section class="pt-6 pb-4 transition-colors">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <article class="group flex flex-col md:h-full min-h-0 pb-3 border-b border-zinc-200 dark:border-zinc-800">
            {{-- Categoria: mesma altura (h-5) nos 3 cards --}}
            <div class="h-5 mb-2 shrink-0 inline-flex items-center gap-2">
                <a href="#"
                    class="font-raleway text-xs sm:text-[13px] font-extrabold text-[#0073E6] dark:text-sky-400 hover:underline">
                    Declaração
                </a>
                <button type="button"
                    class="text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 transition-colors cursor-pointer"
                    title="Compartilhar notícia" aria-label="Compartilhar notícia">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <circle cx="18" cy="5" r="2.5" />
                        <circle cx="6" cy="12" r="2.5" />
                        <circle cx="18" cy="19" r="2.5" />
                        <line x1="8.3" y1="13.2" x2="15.7" y2="17.8" />
                        <line x1="15.7" y1="6.2" x2="8.3" y2="10.8" />
                    </svg>
                </button>
            </div>

            {{-- Foto --}}
            <a href="#"
                class="relative block w-full aspect-[4/5] overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-3">
                <img src="https://picsum.photos/seed/politica1/800/1000" alt="Notícia em destaque"
                    class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-[1.02] transition-transform duration-300">
            </a>

            {{-- Bloco de texto: IDÊNTICO nos 3 cards (mesma fonte e mesma altura) --}}
            <div class="shrink-0 md:h-[100px] md:overflow-hidden">
                <h2
                    class="line-clamp-2 font-editorial text-[22px] sm:text-2xl leading-[1.15] font-bold tracking-[-0.015em]">
                    <a href="#" class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                        Wellington aguarda decisão de Lula sobre seu futuro político em 2027
                    </a>
                </h2>
                <p
                    class="line-clamp-2 mt-1.5 font-raleway text-[13px] sm:text-sm font-normal text-zinc-600 dark:text-zinc-300 leading-snug">
                    Wellington Dias sinalizou estar à disposição de Lula para assumir novas responsabilidades.
                </p>
            </div>
        </article>

        <div class="md:relative">
            <div class="grid gap-6 md:gap-3 md:absolute md:inset-0 md:grid-rows-[repeat(2,minmax(0,1fr))]">

                <article
                    class="group flex flex-col md:h-full min-h-0 pb-3 border-b border-zinc-200 dark:border-zinc-800">
                    {{-- Categoria: mesma altura (h-5) nos 3 cards --}}
                    <div class="h-5 mb-2 shrink-0 inline-flex items-center gap-2">
                        <a href="#"
                            class="font-raleway text-xs sm:text-[13px] font-extrabold text-[#0073E6] dark:text-sky-400 hover:underline">
                            Adesão ao partido
                        </a>
                        <button type="button"
                            class="text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 transition-colors cursor-pointer"
                            title="Compartilhar notícia" aria-label="Compartilhar notícia">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <circle cx="18" cy="5" r="2.5" />
                                <circle cx="6" cy="12" r="2.5" />
                                <circle cx="18" cy="19" r="2.5" />
                                <line x1="8.3" y1="13.2" x2="15.7" y2="17.8" />
                                <line x1="15.7" y1="6.2" x2="8.3" y2="10.8" />
                            </svg>
                        </button>
                    </div>

                    {{-- Foto --}}
                    <a href="#"
                        class="relative block w-full aspect-[16/9] md:aspect-auto md:flex-1 md:min-h-0 overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-3">
                        <img src="https://picsum.photos/seed/politica2/800/500" alt="Notícia secundária 1"
                            class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-[1.02] transition-transform duration-300">
                    </a>

                    {{-- Bloco de texto: IDÊNTICO nos 3 cards (mesma fonte e mesma altura) --}}
                    <div class="shrink-0 md:h-[100px] md:overflow-hidden">
                        <h2
                            class="line-clamp-2 font-editorial text-[22px] sm:text-2xl leading-[1.15] font-bold tracking-[-0.015em]">
                            <a href="#"
                                class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                                PSD mira filiação de mais 15 prefeitos após novas adesões
                            </a>
                        </h2>
                        <a href="#"
                            class="mt-1.5 inline-flex items-start gap-1.5 font-raleway text-[13px] font-medium text-zinc-700 dark:text-zinc-300 hover:text-[#0073E6] dark:hover:text-sky-400 transition-colors">
                            <span class="w-1.5 h-1.5 mt-1.5 rounded-full bg-[#0073E6] dark:bg-sky-400 shrink-0"></span>
                            <span class="line-clamp-2">PSD amplia base política no Piauí com filiação de cinco
                                prefeitos</span>
                        </a>
                    </div>
                </article>

                <article
                    class="group flex flex-col md:h-full min-h-0 pb-3 border-b border-zinc-200 dark:border-zinc-800">
                    {{-- Categoria: mesma altura (h-5) nos 3 cards --}}
                    <div class="h-5 mb-2 shrink-0 inline-flex items-center gap-2">
                        <a href="#"
                            class="font-raleway text-xs sm:text-[13px] font-extrabold text-[#0073E6] dark:text-sky-400 hover:underline">
                            Entrevista
                        </a>
                        <button type="button"
                            class="text-emerald-600 hover:text-emerald-700 dark:text-emerald-400 transition-colors cursor-pointer"
                            title="Compartilhar notícia" aria-label="Compartilhar notícia">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <circle cx="18" cy="5" r="2.5" />
                                <circle cx="6" cy="12" r="2.5" />
                                <circle cx="18" cy="19" r="2.5" />
                                <line x1="8.3" y1="13.2" x2="15.7" y2="17.8" />
                                <line x1="15.7" y1="6.2" x2="8.3" y2="10.8" />
                            </svg>
                        </button>
                    </div>

                    {{-- Foto --}}
                    <a href="#"
                        class="relative block w-full aspect-[16/9] md:aspect-auto md:flex-1 md:min-h-0 overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-3">
                        <img src="https://picsum.photos/seed/politica3/800/500" alt="Notícia secundária 2"
                            class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-[1.02] transition-transform duration-300">
                    </a>

                    {{-- Bloco de texto: IDÊNTICO nos 3 cards (mesma fonte e mesma altura) --}}
                    <div class="shrink-0 md:h-[100px] md:overflow-hidden">
                        <h2
                            class="line-clamp-2 font-editorial text-[22px] sm:text-2xl leading-[1.15] font-bold tracking-[-0.015em]">
                            <a href="#"
                                class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                                Gil Carlos destaca saúde e educação como prioridades na Alepi
                            </a>
                        </h2>
                        <p
                            class="line-clamp-2 mt-1.5 font-raleway text-[13px] sm:text-sm font-normal text-zinc-600 dark:text-zinc-300 leading-snug">
                            "Vou continuar no Parlamento. O povo me elegeu para exercer o mandato de deputado", disse.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
