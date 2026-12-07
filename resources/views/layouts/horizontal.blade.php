<!doctype html>
<html {!! View::hasSection('html_attributes') ? View::yieldContent('html_attributes') : 'lang="en" data-layout="topnav" data-topbar-color="dark" data-menu-color="light"' !!}>
<head>
    @include('layouts.partials.head')
</head>
<body{!! View::hasSection('body_attributes') ? ' ' . trim(View::yieldContent('body_attributes')) : '' !!}>
    <!-- Begin page -->
    <div class="wrapper">
        @include('layouts.partials.topbar')
        @include('layouts.partials.topnav')

        <!-- ============================================================== -->
        <!-- Start Main Content -->
        <!-- ============================================================== -->
        <div class="content-page">
            @yield('content')

            @include('layouts.partials.footer')
        </div>
        <!-- ============================================================== -->
        <!-- End of Main Content -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    @include('layouts.partials.customizer')
    @include('layouts.partials.scripts')
</body>
</html>
