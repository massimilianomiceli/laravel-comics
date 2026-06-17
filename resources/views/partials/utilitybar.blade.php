    @php
        $links = [
            ['text' => 'digital comics', 'url' => '#', 'img' => 'resources/img/buy-comics-digital-comics.png'],
            ['text' => 'dc merchandise', 'url' => '#', 'img' => 'resources/img/buy-comics-merchandise.png'],
            ['text' => 'subscription', 'url' => '#', 'img' => 'resources/img/buy-comics-subscriptions.png'],
            ['text' => 'comic shop locator', 'url' => '#', 'img' => 'resources/img/buy-comics-shop-locator.png'],
            ['text' => 'dc power visa', 'url' => '#', 'img' => 'resources/img/buy-dc-power-visa.svg'],
        ];
    @endphp

    <div class="container-fluid containerBgBlue">
        <div class="container">
            <nav class="py-5">
                <ul class="d-flex justify-content-around list-unstyled my-0 gap-4">
                    @foreach ($links as $link)
                        <li class="d-flex">
                            <img src="{{ Vite::asset($link['img']) }}" class="navImg me-3" alt="" />

                            <a href="{{ $link['url'] }}"
                                class="lightText d-flex align-items-center text-decoration-none">
                                {{ strtoupper($link['text']) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </div>
