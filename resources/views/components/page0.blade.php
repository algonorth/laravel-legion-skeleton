<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="description" content="Magic the Gathering Community Hub">
        <meta name="author" content="Neuron.Blue">

        <title>Neuron.Blue</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon/legion-favicon-32.png') }}">
        <meta property="og:image" content="{{ asset('favicon/legion-open-graph-image.png') }}">

        <link id="theme" rel="stylesheet" href="{{ asset('css/adrenaline.css') }}">
    </head>

    <body>
        {!! $slot !!}

        <script src="{{ asset('js/adrenaline.js') }}"></script>
    </body>
</html>
