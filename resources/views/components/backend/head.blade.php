
{{-- Basic Page Information --}}
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">

{{-- SEO: Dynamic Page Metadata --}}
<title>@yield('title', config('app.name', 'Application'))</title>

<meta name="description" content="@yield('meta_description', config('app.name', 'Application') . ' - Manage your business operations efficiently with a secure and reliable management system.')">

<meta name="keywords" content="@yield('meta_keywords', 'Business Management, Admin Dashboard, Management System, CRM, ERP, Operations Management')">

<meta name="author" content="{{ config('app.author', config('app.name', 'Application')) }}">

<meta name="robots" content="@yield('meta_robots', 'noindex, nofollow')">

{{-- Canonical URL --}}
<link rel="canonical" href="@yield('canonical_url', url()->current())">

{{-- Open Graph Metadata --}}
<meta property="og:type" content="website">
<meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', config('app.name', 'Application'))))">
<meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', 'Business Management System')))">
<meta property="og:url" content="{{ url()->current() }}">

{{-- Title --}}
<title>@yield('title') | {{ config('app.name', 'TradeBO') }}</title>

{{-- CSRF --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- Site favicon --}}
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('backend/assets/favicon.ico') }}" />
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('backend/assets/favicon.ico') }}" />
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('backend/assets/favicon.ico') }}" />

{{-- CSS (CRITICAL FIRST) --}}
<link rel="stylesheet" href="{{ asset('backend/assets/vendors/styles/core.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/vendors/styles/icon-font.min.css') }}">

{{-- NON-CRITICAL CSS --}}
<link rel="preload" href="{{ asset('backend/assets/vendors/styles/style.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet" href="{{ asset('backend/assets/vendors/styles/style.css') }}">
</noscript>

{{-- Plugins CSS --}}
<link rel="stylesheet" href="{{ asset('backend/assets/src/plugins/jquery-steps/jquery.steps.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/src/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css') }}">

{{-- DataTables CSS --}}
<link rel="stylesheet" href="{{ asset('backend/assets/src/plugins/datatables/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/src/plugins/datatables/css/responsive.bootstrap4.min.css') }}">

{{-- GOOGLE FONTS (OPTIMIZED) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&family=Poppins:wght@400;500;600&display=swap"
    rel="stylesheet"
>

{{-- Toaster Message --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js" ></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" type="text/css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
