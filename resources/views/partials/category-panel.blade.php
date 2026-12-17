{{-- Elemento 5: Painel de Editoria (3 colunas: 1 card com foto + 2 chamadas de texto em cada) --}}
@php
    $accentColor = $color ?? '#dc2626';
    $sectionTitle = $title ?? 'Política';
    $sectionUrl = $url ?? '#';

    $columns = [
        [
            'photo' => 'pol-panel-1',
            'main_title' => 'Evaldo Gomes define prioridades para o seu próximo mandato na Assembleia; PI',
            'items' => [
                [
                    'hat' => 'Saiba detalhes',
                    'title' => 'Charles Pessoa comenta a possibilidade de disputar Prefeitura de THE em 2028',
                ],
                [
                    'hat' => 'Juventude na política',
                    'title' => 'Breno Macedo apresenta as prioridades para mandato na Assembleia Legislativa',
                ],
            ],
        ],
        [
            'photo' => 'pol-panel-2',
            'main_title' => 'Enzo Samuel aceita o convite de Rafael Fonteles e fala sobre as eleições de 2028',
            'items' => [
                [
                    'hat' => 'Foco no litoral',
                    'title' => 'Dep. Rubens destaca compromisso com o desenvolvimento da Planície Litorânea',
                ],
                [
                    'hat' => 'Recursos',
                    'title' => 'Ex-prefeita de Jacobina do PI é alvo de ação por aplicação irregular na saúde',
                ],
            ],
        ],
        [
            'photo' => 'pol-panel-3',
            'main_title' => 'Rafael Fonteles é diplomado para novo mandato e diz: "Confiança dos piauienses"',
            'items' => [
                ['hat' => 'Apoio', 'title' => 'Mais de 11 deputados apoiam Dr. Vinicius para presidir a Assembleia'],
                [
                    'hat' => 'Filiações',
                    'title' => 'PSD mira filiação de mais 15 prefeitos no Piauí após novas adesões e projeta 2028',
                ],
            ],
        ],
    ];
@endphp

<section class="py-7 border-b border-zinc-200 dark:border-zinc-800 transition-colors">
    {{-- Cabeçalho do Painel --}}
    <div class="flex items-center justify-between gap-4 mb-5">
        <h2 class="font-raleway text-2xl sm:text-3xl font-extrabold tracking-tight" style="color: {{ $accentColor }};">
            <a href="{{ $sectionUrl }}" class="hover:opacity-85 transition-opacity">
                {{ $sectionTitle }}
            </a>
        </h2>

        <a href="{{ $sectionUrl }}"
            class="inline-flex items-center px-3 py-1 rounded-sm font-raleway text-[11px] font-extrabold uppercase tracking-wider text-white hover:opacity-90 transition-opacity"
            style="background-color: {{ $accentColor }};">
            + {{ $sectionTitle }}
        </a>
    </div>

    {{-- Grid de 3 colunas --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($columns as $col)
            <div class="flex flex-col">
                {{-- Card Principal com Foto --}}
                <article class="group pb-4 border-b border-zinc-200 dark:border-zinc-800">
                    <a href="#"
                        class="block aspect-[16/10] w-full overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-3">
                        <img src="https://picsum.photos/seed/{{ $col['photo'] }}/640/400" alt="{{ $col['main_title'] }}"
                            class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition-transform duration-300">
                    </a>

                    <h3
                        class="font-editorial text-lg sm:text-[20px] font-bold leading-[1.2] tracking-[-0.015em] line-clamp-3">
                        <a href="#" class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                            {{ $col['main_title'] }}
                        </a>
                    </h3>
                </article>

                {{-- 2 Chamadas de Texto abaixo da foto --}}
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @foreach ($col['items'] as $item)
                        <article class="py-3.5">
                            <span class="block font-raleway text-[11px] font-extrabold uppercase tracking-wide mb-1"
                                style="color: {{ $accentColor }};">
                                {{ $item['hat'] }}
                            </span>

                            <h4 class="font-raleway text-sm sm:text-[15px] font-bold leading-snug line-clamp-3">
                                <a href="#"
                                    class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                                    {{ $item['title'] }}
                                </a>
                            </h4>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
