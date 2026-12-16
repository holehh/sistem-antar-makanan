<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
    @include('landing.layouts.head')
</head>


<body class="body-bg">

    <!-- Back To Top start -->
    <!-- <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button> -->

    <!-- Preloader Start -->
    @include('landing.layouts.prealoader')

    <!-- Offcanvas Area Start -->
    @include('landing.layouts.canvas')

    <!-- Header Section Start -->
    @include('landing.layouts.header')


    @yield('content')

    <!-- Footer section start -->
    @include('landing.layouts.footer')


    @include('landing.layouts.script')
</body>

</html>