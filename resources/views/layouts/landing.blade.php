<!doctype html>
<html {!! View::hasSection('html_attributes') ? View::yieldContent('html_attributes') : 'lang="en"' !!}>
<head>
    @include('layouts.partials.head')
</head>
<body{!! View::hasSection('body_attributes') ? ' ' . trim(View::yieldContent('body_attributes')) : '' !!}>
    @yield('content')

    @include('layouts.partials.customizer')
    @include('layouts.partials.scripts')
</body>
</html>
