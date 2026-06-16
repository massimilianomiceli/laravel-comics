@php
    $links = [
        ["text" => "characters", "url" => "#", "active" =>  false],
        ["text" => "comics", "url" => "#", "active" =>  true],
        ["text" => "movies", "url" => "#", "active" =>  false],
        ["text" => "tv", "url" => "#", "active" =>  false],
        ["text" => "games", "url" => "#", "active" =>  false],
        ["text" => "collectibles", "url" => "#", "active" =>  false],
        ["text" => "videos", "url" => "#", "active" =>  false],
        ["text" => "fans", "url" => "#", "active" =>  false],
        ["text" => "news", "url" => "#", "active" =>  false],
        ["text" => "shop", "url" => "#", "active" =>  false]
    ];
@endphp

 <nav class="dcNavbar d-flex justify-content-around align-items-center">
            <img src="{{Vite::asset('resources/img/dc-logo.png')}}" id="logo" alt="DC logo"/>
            <ul class="d-flex align-items-stretch h-100 my-0 list-unstyled gap-4">
                @foreach($links as $link)
                    <li class="d-flex align-items-stretch">
                        <a href="{{ $link['url'] }}" class="dcNavbarLink {{ $link['active'] ? 'dcNavbarLinkActive' : '' }} d-flex align-items-center fw-bold fs-6 text-decoration-none">
                            {{strtoupper($link['text'])}}
                        </a>
                    </li>
                @endforeach                
            </ul>
        </nav>      