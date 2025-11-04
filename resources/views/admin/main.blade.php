@include('admin.layouts.head');
  <div class="container-scroller">
@include('admin.layouts.sidebar');
 <div class="container-fluid page-body-wrapper">
    @include('admin.layouts.navbar');

 <div class="main-panel">
@include('admin.layouts.alert');
 <div class="content-wrapper">
  @include('admin.layouts.alert')

@yield('content')

@include('admin.layouts.footer');

