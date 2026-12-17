@extends('layouts.master')

@section('content')
    @include('partials.headline')

    @include('partials.featured-grid')

    @include('partials.news-grid-ad')

    {{-- Elemento 5: Painel de Editoria (Política) --}}
    @include('partials.category-panel', [
        'title' => 'Política',
        'color' => '#dc2626',
        'url' => '#',
    ])

    {{-- Elemento 6: Painel Municípios do Piauí --}}
    @include('partials.municipios-panel', [
        'title' => 'Municípios do Piauí',
        'url' => '#',
    ])
@endsection
