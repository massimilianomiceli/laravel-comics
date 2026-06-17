@extends('layout/defaultLayout')

@section('titolo')
    Comics
@endsection

@section('comics')
    @php
        $comics = config('comics');
    @endphp

    <div id="jumbotron" style="background-image: url('{{ Vite::asset('resources/img/jumbotron.jpg') }}')"></div>
    <div class="container-fluid containerBgDark">
        <div class="containerArticle container">
            <label class="containerArticleLabel px-3 py-1">CURRENT SERIES</label>
            <section class="row pt-5">
                @foreach ($comics as $comic)
                    <article class="col-2">
                        <img src="{{ $comic['thumb'] }}" class="articleImg" alt="{{ $comic['description'] }}" />
                        <h3 class="lightText mb-3">{{ strtoupper($comic['series']) }}</h3>
                    </article>
                @endforeach
            </section>

            <div class="row justify-content-center">
                <button class="btnLoad mb-3" type="button">LOAD MORE</button>
            </div>
        </div>
    </div>
@endsection
