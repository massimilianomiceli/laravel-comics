@extends('layout/defaultLayout')

@section('titolo')
    Comics
@endsection

@section('contenuto')
    @php
        $comics = config('comics');
    @endphp

    <div id="jumbotron" style="background-image: url('{{ Vite::asset('resources/img/jumbotron.jpg') }}')"></div>
    <div class="container-fluid containerBgDark">
        <div class="containerArticle container">
            <label class="containerArticleLabel px-4 py-1">CURRENT SERIES</label>
            <section class="row pt-5">
                @foreach ($comics as $comic)
                    <x-comic-card>
                        <x-slot:thumb>{{ $comic['thumb'] }}</x-slot>
                        <x-slot:description>{{ $comic['description'] }}</x-slot>
                        <x-slot:series>{{ $comic['series'] }}</x-slot>
                    </x-comic-card>
                @endforeach
            </section>

            <div class="text-center">
                <button class="btnLoad mb-3" type="button">LOAD MORE</button>
            </div>
        </div>
    </div>
@endsection
