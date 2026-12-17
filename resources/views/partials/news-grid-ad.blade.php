{{-- Elemento 4: Grade de 8 Notícias (4x2) + Banner Lateral (Ads) --}}
<section class="py-6 border-b border-zinc-200 dark:border-zinc-800 transition-colors">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        {{-- Esquerda: 8 notícias em grid 4x2 (ocupa 9 ou 10 das 12 colunas no desktop) --}}
        <div class="lg:col-span-9 grid grid-cols-2 sm:grid-cols-4 gap-x-4 gap-y-6">

            @php
                $mockNews = [
                    ['img' => 'n1', 'title' => 'Prefeito é preso após denúncia e caso repercute na região'],
                    ['img' => 'n2', 'title' => 'Polícia investiga ocorrência registrada na zona sul'],
                    ['img' => 'n3', 'title' => 'Filha de apresentadora é internada após piora no quadro'],
                    ['img' => 'n4', 'title' => 'Pais são conduzidos pela PM após incidente doméstico'],
                    ['img' => 'n5', 'title' => 'Após uma semana de retorno, dirigente agenda nova viagem'],
                    ['img' => 'n6', 'title' => 'Publicação gera repercussão e comentários nas redes'],
                    ['img' => 'n7', 'title' => 'Atleta morre aos 30 anos e família confirma causa'],
                    ['img' => 'n8', 'title' => 'Câmeras flagraram furto rápido em estacionamento no centro'],
                ];
            @endphp

            @foreach ($mockNews as $item)
                <article class="group flex flex-col">
                    <a href="#"
                        class="block aspect-[16/10] w-full overflow-hidden rounded-sm bg-zinc-200 dark:bg-zinc-800 mb-2">
                        <img src="https://picsum.photos/seed/{{ $item['img'] }}/480/300" alt="{{ $item['title'] }}"
                            class="w-full h-full object-cover object-top group-hover:scale-[1.03] transition-transform duration-300">
                    </a>

                    <h3 class="font-raleway text-[13px] sm:text-sm font-semibold leading-snug line-clamp-3">
                        <a href="#"
                            class="text-zinc-900 dark:text-zinc-100 hover:text-[#0073E6] dark:hover:text-sky-400 transition-colors">
                            {{ $item['title'] }}
                        </a>
                    </h3>
                </article>
            @endforeach

        </div>

        {{-- Direita: Banner / Ads Vertical (ocupa 3 das 12 colunas no desktop) --}}
        <aside class="lg:col-span-3 flex flex-col justify-center">
            <div
                class="w-full h-[250px] lg:h-full lg:min-h-[300px] rounded-sm border border-dashed border-zinc-300 dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-900 flex flex-col items-center justify-center p-4 text-center overflow-hidden">
                {{-- Quando tiver o código do Google Ads (300x250 ou 300x600 / responsivo), cole aqui dentro --}}
                <span class="text-[10px] font-semibold uppercase tracking-widest text-zinc-400 dark:text-zinc-500 mb-1">
                    Publicidade
                </span>
                <span class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
                    Espaço Ads • 300×250 / Vertical
                </span>
            </div>
        </aside>

    </div>
</section>
