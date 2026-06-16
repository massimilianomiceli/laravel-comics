<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("titolo")</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <header>
        @include("partials/navbar")
    </header>
    <main>
        @yield("contenuto")    
    </main>
    <footer>
        @include("partials/utilitybar")
        @include("partials/footerLinks")
        @include("partials/socialbar")
    </footer>
</body>
</html>