<!DOCTYPE html>
<!--
 // Name: ekash
 // Description: Personal Finance Management Admin Dashboard App Template
 // Version: 1.0.0
 // Developed on 2025-05-28
 // Email : pixcelsthemes@gmail.com
 // Author: Pixcels Themes
 // URL: https://themeforest.net/user/pixcelsthemes/portfolio
 // Themeforest Profile : https://themeforest.net/user/pixcelsthemes/portfolio
-->

<html lang="en">

@include('components.head')

<body class="dashboard">

    @include('components.preloader')

    <div id="main-wrapper">

        @if (!isset($header))
            @include('components.header')
        @endif

        @if (!isset($sidebar))
            @include('components.sidebar')
        @endif

        @yield('content')

        @if (!isset($footer))
            @include('components.footer')
        @endif

    </div>

    @include('components.script')

</body>

</html>
