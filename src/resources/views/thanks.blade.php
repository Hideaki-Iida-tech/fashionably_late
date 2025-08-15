<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionablyLate</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
    @yield('css')
</head>

<body>
    <form action="/contact" method="get">
        <div class="relative">
            <div class="background">Thank You</div>
            <div class="foreground">
                <div class="message">お問合せありがとうございました</div>
                <div class="button"><button class="button-home" type="submit">HOME</button></div>
            </div>
        </div>
    </form>
</body>

</html>