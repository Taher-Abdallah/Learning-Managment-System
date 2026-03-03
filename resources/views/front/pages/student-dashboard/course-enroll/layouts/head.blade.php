<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no" />
    <title>EduCore - Online Courses & Education HTML Template</title>
    <link rel="icon" type="image/png" href="{{ asset('user-assets') }}/images/favicon.png">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/bootstrap.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="url" content="{{ url('/') }}">
    <meta name="lesson-content-url" content="{{ route('student.lesson-content') }}">
    <meta name="update-watch-url" content="{{ route('student.update-watch-history') }}">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/animated_barfiller.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/slick.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/venobox.min.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/scroll_button.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/nice-select.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/pointer.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/jquery.calendar.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/range_slider.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/startRating.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/video_player.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/jquery.simple-bar-graph.min.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/select2.min.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/sticky_menu.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/animate.css">

    <link rel=" stylesheet" href="{{ asset('user-assets') }}/css/spacing.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/style.css">
    <link rel="stylesheet" href="{{ asset('user-assets') }}/css/responsive.css">
    @vite('resources/js/frontend/player.js')
</head>