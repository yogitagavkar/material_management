<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Material Management System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

@include('partials.navbar')

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 p-0">

            @include('partials.sidebar')

        </div>

        <div class="col-md-10">

            <div class="container py-4">

                @include('partials.flash-message')

                @yield('content')

            </div>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>

</html>