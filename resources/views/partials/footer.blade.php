@php
    $footerLinks = [
        [
            "title" => "dc comics",
            "links" => [
                ["name" => "Character", "url" => "#"],
                ["name" => "Comics", "url" => "#"],
                ["name" => "Movies", "url" => "#"],
                ["name" => "TV", "url" => "#"],
                ["name" => "Games", "url" => "#"],
                ["name" => "Videos", "url" => "#"],
                ["name" => "News", "url" => "#"],
            ],
        ],
        [
            "title" => "shop",
            "links" => [
                ["name" => "Shop DC", "url" => "#"],
                ["name" => "Shop DC Collectibles", "url" => "#"],
            ],
        ],
        [
            "title" => "dc",
            "links" => [
                ["name" => "Terms of use", "url" => "#"],
                ["name" => "Privacy policy (New)", "url" => "#"],
                ["name" => "Ad Choices", "url" => "#"],
                ["name" => "Advertising", "url" => "#"],
                ["name" => "Jobs", "url" => "#"],
                ["name" => "Subscriptions", "url" => "#"],
                ["name" => "Talent workshops", "url" => "#"],
                ["name" => "CPSC Certificates", "url" => "#"],
                ["name" => "Ratings", "url" => "#"],
                ["name" => "Shop Help", "url" => "#"],
                ["name" => "Contact Us", "url" => "#"],
            ],
        ],
        [
            "title" => "sites",
            "links" => [
                ["name" => "DC", "url" => "#"],
                ["name" => "MAD magazine", "url" => "#"],
                ["name" => "DC Kids", "url" => "#"],
                ["name" => "DC Universe", "url" => "#"],
                ["name" => "DC Power Visa", "url" => "#"],
            ],
        ],
    ];

    $socialIcons = [
        ["site" => "Facebook", "img" => "resources/img/footer-facebook.png", "url" => "#"],
        ["site" => "Twitter", "img" => "resources/img/footer-twitter.png", "url" => "#"],
        ["site" => "You Tube", "img" => "resources/img/footer-youtube.png", "url" => "#"],
        ["site" => "Pintarest", "img" => "resources/img/footer-pinterest.png", "url" => "#"],
        ["site" => "Periscope", "img" => "resources/img/footer-periscope.png", "url" => "#"],
    ];
@endphp

<div class="container-fluid containerBgFooter" style="background-image: url('{{ Vite::asset('resources/img/footer-bg.jpg') }}')">
    <div class="container position-relative">
        <img src="{{ Vite::asset('resources/img/dc-logo-bg.png') }}" class="footerLogo" alt="DC logo background" />

        <nav class="d-flex gap-1 py-5">
            @foreach($footerLinks as $footerLink)
                <div class="col-1">
                    <h4 class="footerTitle">
                        {{ strtoupper($footerLink['title']) }}
                    </h4>

                    <ul class="d-flex flex-column list-unstyled my-1">
                        @foreach($footerLink['links'] as $link)
                            <li class="d-flex p-0">
                                <a href="{{ $link['url'] }}" class="footerLinks text-decoration-none mb-0">
                                    {{ $link['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
    </div>
</div>

<div class="container-fluid containerBgFooter2 py-4">
    <div class="container d-flex justify-content-between align-items-center">
        <button class="btnSignUp" type="button">
            SIGN-UP NOW!
        </button>

        <nav class="d-flex align-items-center">
            <h4 class="socialLabel">
                FOLLOW US
            </h4>

            <ul class="d-flex justify-content-around list-unstyled gap-3 my-0">
                @foreach($socialIcons as $socialIcon)
                    <li class="d-flex">
                        <a href="{{ $socialIcon['url'] }}" class="lightText d-flex align-items-center text-decoration-none">
                            <img src="{{ Vite::asset($socialIcon['img']) }}" alt="{{ $socialIcon['site'] }}" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
    </div>
</div>