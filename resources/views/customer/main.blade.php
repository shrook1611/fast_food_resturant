
@include('customer.layouts.head')
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="">
    </div>
    <!-- header section strats -->
   @include('customer.layouts.header')
    <!-- end header section -->
    <!-- slider section -->
   @include('customer.layouts.slider')
    <!-- end slider section -->
  </div>

  <!-- offer section -->


@include('customer.layouts.offers')
  <!-- end offer section -->
@include('admin.layouts.alert')
  <!-- food section -->

@yield('content')

  <!-- end food section -->




  <!-- client section -->

@include('customer.layouts.clientcomments')

  <!-- end client section -->

  <!-- footer section -->
 @include('customer.layouts.footer')
  <!-- end footer section -->