@props(['theme' => 'light', 'title' => 'M.A.D. Class'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if ($theme === 'dark')
        <link rel="stylesheet" href="{{ asset('slopstrap/slopstrap.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <title>{{ $title }}</title>
</head>
<body class="{{ $theme === 'dark' ? 'slop-body' : 'light-page' }}">
    <x-navigation :slopstrap="$theme === 'dark'"></x-navigation>
    {{$slot}}
    @if ($theme === 'dark')
        <script src="{{ asset('slopstrap/slopstrap.js') }}" defer></script>
    @endif
</body>
</html>
