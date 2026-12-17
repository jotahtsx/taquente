{{-- Elemento 6: Painel Municípios do Piauí (mesmo estilo de cabeçalho de Política) --}}
@php
    $sectionTitle = $title ?? 'Municípios do Piauí';
    $buttonLabel = $buttonLabel ?? 'Municípios';
    $accentColor = $color ?? '#1F3A5F';
    $sectionUrl = $url ?? '#';

    $items = [
        [
            'city' => 'Timon',
            'photo' => 'mun-timon',
            'title' => 'Prefeitura de Timon entrega escola reformada e amplia atendimento',
            'description' =>
                'Unidade atende 250 estudantes e passa a contar com espaço voltado à inclusão de crianças atípicas.',
        ],
        [
            'city' => 'Joaquim Pires',
            'photo' => 'mun-jp',
            'title' => 'Prefeito Deyvison Cruz anuncia rateio de R$ 4,46 milhões',
            'description' =>
                'A medida reconhece a dedicação dos profissionais que trabalham diariamente na formação dos estudantes.',
        ],
    ];
@endphp

<section class="py-7 border-b border-zinc-200 dark:border-zinc-800 transition-colors">
    {{-- Cabeçalho no mesmo estilo de Política --}}
    <div class="flex items-center justify-between gap-4 mb-5">
        <h2 class="font-raleway text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: {{ $accentColor }};">
            <a href="{{ $sectionUrl }}" class="hover:opacity-85 transition-opacity dark:brightness-125">
                {{ $sectionTitle }}
            </a>
        </h2>

        <a href="{{ $sectionUrl }}"
            class="inline-flex items-center px-3 py-1 rounded-sm font-raleway text-[11px] font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition-opacity"
            style="background-color: {{ $accentColor }};">
            + {{ $buttonLabel }}
        </a>
    </div>

    {{-- Grid de 2 Colunas --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
        @foreach ($items as $item)
            <article class="group flex flex-col">
                {{-- Cidade (Chapéu) + ícone de compartilhar --}}
                <div class="h-5 mb-2.5 inline-flex items-center gap-2">
                    <a href="#"
                        class="font-raleway text-xs sm:text-[13px] font-extrabold text-[#0073E6] dark:text-sky-400 hover:underline">
                        {{ $item['city'] }}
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

                {{-- Foto grande --}}
                <a href="#"
                    class="block aspect-[16/10] w-full overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-3.5">
                    <img src="https://picsum.photos/seed/{{ $item['photo'] }}/800/500" alt="{{ $item['title'] }}"
                        class="w-full h-full object-cover object-top group-hover:scale-[1.02] transition-transform duration-300">
                </a>

                {{-- Título (Playfair Display) --}}
                <h3 class="font-editorial text-2xl sm:text-[28px] font-bold leading-[1.15] tracking-[-0.015em]">
                    <a href="#" class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                        {{ $item['title'] }}
                    </a>
                </h3>

                {{-- Descrição (Raleway Regular) --}}
                <p
                    class="mt-2 font-raleway text-sm sm:text-[15px] font-normal text-zinc-600 dark:text-zinc-300 leading-snug">
                    {{ $item['description'] }}
                </p>
            </article>
        @endforeach
    </div>
</section>
