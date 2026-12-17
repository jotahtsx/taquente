{{--
    Fileira de 4 notícias (largura total), para ficar logo abaixo dos destaques.
    Uso na home: @include('partials.noticias-quatro')
    Todos os cards têm a mesma estrutura e alturas iguais: foto, título e descrição ficam na mesma reta.
--}}
@php
    // Dados de exemplo — troque pelo seu $noticias vindo do controller (ex.: $maisNoticias)
    $noticias = [
        [
            'cat' => 'Política',
            'seed' => 'q1',
            'title' => 'Prefeito anuncia pacote de obras para o interior do estado',
            'desc' => 'Investimento deve beneficiar mais de 20 cidades da região ao longo do próximo ano.',
        ],
        [
            'cat' => 'Saúde',
            'seed' => 'q2',
            'title' => 'Hospital regional amplia atendimento e abre novas vagas',
            'desc' => 'Unidade passa a funcionar com mais leitos e equipe reforçada a partir de janeiro.',
        ],
        [
            'cat' => 'Educação',
            'seed' => 'q3',
            'title' => 'Escolas estaduais recebem reforma antes do início do ano letivo',
            'desc' => 'Obras incluem salas, quadras e bibliotecas em dezenas de unidades.',
        ],
        [
            'cat' => 'Cidades',
            'seed' => 'q4',
            'title' => 'Festival de fim de ano movimenta o comércio no centro',
            'desc' => 'Programação reúne shows, feira de artesanato e gastronomia típica.',
        ],
    ];
@endphp

<section class="py-4 border-b border-zinc-200 dark:border-zinc-800 transition-colors">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-6">
        @foreach ($noticias as $n)
            <article class="group flex flex-col">
                <div class="h-5 mb-2 shrink-0 inline-flex items-center gap-2">
                    <a href="#"
                        class="font-raleway text-xs font-extrabold text-[#0073E6] dark:text-sky-400 hover:underline">
                        {{ $n['cat'] }}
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

                {{-- Foto com proporção fixa: as 4 ficam do mesmo tamanho --}}
                <a href="#"
                    class="relative block w-full aspect-[3/2] overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-2.5">
                    <img src="https://picsum.photos/seed/{{ $n['seed'] }}/600/400" alt="{{ $n['title'] }}"
                        loading="lazy"
                        class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-[1.02] transition-transform duration-300">
                </a>

                {{-- Bloco de texto com altura fixa: título (até 2 linhas) + descrição (até 2 linhas) --}}
                <div class="md:h-[108px] md:overflow-hidden">
                    <h3
                        class="line-clamp-2 font-editorial text-lg sm:text-xl leading-[1.15] font-bold tracking-[-0.015em]">
                        <a href="#" class="text-zinc-900 dark:text-zinc-100 hover:opacity-80 transition-opacity">
                            {{ $n['title'] }}
                        </a>
                    </h3>
                    <p
                        class="line-clamp-2 mt-1.5 font-raleway text-[13px] sm:text-sm text-zinc-600 dark:text-zinc-300 leading-snug">
                        {{ $n['desc'] }}
                    </p>
                </div>
            </article>
        @endforeach
    </div>
</section>
