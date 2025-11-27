<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="Magic the Gathering Community Hub">
        <meta name="author" content="LEGION">

        <title>Neuron.Blue {!! $title !!}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon/legion-favicon-32.png') }}">
        <meta property="og:image" content="{{ asset('favicon/legion-open-graph-image.png') }}">

        <link id="theme" rel="stylesheet" href="{{ asset('css/adrenaline.css') }}" type="text/css">
        <link rel="stylesheet" href="{{ asset('prism/prism.css') }}" type="text/css">
        <link rel="stylesheet" href="{{ asset('css/keyrune.min.css') }}" type="text/css" />
        <link rel="stylesheet" href="{{ asset('css/mana.min.css') }}" type="text/css" />

        {!! $css !!}
    </head>

    <body>
        <x-navbar></x-navbar>

        {!! $content !!}

        <x-footer></x-footer>

        <script src="{{ asset('js/adrenaline.js') }}"></script>
        <script src="{{ asset('prism/prism.js') }}"></script>

        {!! $js !!}
    </body>
</html>