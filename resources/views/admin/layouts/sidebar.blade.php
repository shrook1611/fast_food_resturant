 <nav class="sidebar sidebar-offcanvas" id="sidebar">
   <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
     <a class="sidebar-brand brand-logo text-white" href="{{url('home')}}">Resturant</a>
     <a class="sidebar-brand brand-logo-mini text-white" href="{{url('home')}}">Resturant</a>
   </div>
   <ul class="nav">
     <li class="nav-item profile">
       <div class="profile-desc">
         <div class="profile-pic">
           <div class="count-indicator">
             <img class="img-xs rounded-circle " src="{{asset('admin')}}/assets/images/faces/face15.jpg" alt="">
             <span class="count bg-success"></span>
           </div>
           <div class="profile-name">
             <h5 class="mb-0 font-weight-normal">{{auth()->user()->name}}</h5>

           </div>
         </div>
         <a href="#" id="profile-dropdown" data-toggle="dropdown"><i class="mdi mdi-dots-vertical"></i></a>
         <div class="dropdown-menu dropdown-menu-right sidebar-dropdown preview-list" aria-labelledby="profile-dropdown">
           <a href="{{route('profile.edit')}}" class="dropdown-item preview-item">
             <div class="preview-thumbnail">
               <div class="preview-icon bg-dark rounded-circle">
                 <i class="mdi mdi-settings text-primary"></i>
               </div>
             </div>
             <div class="preview-item-content">
             
               <p class="preview-subject ellipsis mb-1 text-small">Account settings</p>
            
             </div>
           </a>
           <div class="dropdown-divider"></div>
           <a href="{{route('user-password.edit')}}" class="dropdown-item preview-item">
             <div class="preview-thumbnail">
               <div class="preview-icon bg-dark rounded-circle">
                 <i class="mdi mdi-onepassword  text-info"></i>
               </div>
             </div>
             <div class="preview-item-content">
               <p class="preview-subject ellipsis mb-1 text-small">Change Password</p>
             </div>
           </a>
           <div class="dropdown-divider"></div>
         
         </div>
       </div>
     </li>
     <!-- side bar///////////////////////////////////////////////////////////////////////// -->
   
     <li class="nav-item menu-items">
       <a class="nav-link" href="{{url('home')}}">
         <span class="menu-icon">
           <i class="mdi mdi-speedometer"></i>
         </span>
         <span class="menu-title">Dashboard</span>
       </a>
     </li>
     <li class="nav-item menu-items mb-2">
       <a class="nav-link" href="{{url('menucategory')}}">
         <span class="menu-icon">
           <i class="mdi mdi-format-list-bulleted-type"></i>
         </span>
         <span class="menu-title">Menu Categories</span>
         <i class="menu-arrow"></i>
       </a>

     </li>
     <li class="nav-item menu-items">
       <a class="nav-link" href="{{url('menuitem')}}">
         <span class="menu-icon">
           <i class="mdi mdi-tshirt-v"></i>
         </span>
         <span class="menu-title">Menu items</span>
         <i class="menu-arrow"></i>
       </a>

     </li>



      <li class="nav-item menu-items">
       <a class="nav-link" href="{{url('users')}}">
         <span class="menu-icon">
           <i class="mdi mdi-account-multiple"></i>
         </span>
         <span class="menu-title">Users</span>
         <i class="menu-arrow"></i>
       </a>

     </li>


      <li class="nav-item menu-items">
       <a class="nav-link" href="{{route('admin.orders.index')}}">
         <span class="menu-icon">
           <i class="mdi mdi-account-multiple"></i>
         </span>
         <span class="menu-title">Orders</span>
         <i class="menu-arrow"></i>
       </a>

     </li>



    <li class="nav-item menu-items">
       <a class="nav-link" href="{{route('admin.bookings.index')}}">
         <span class="menu-icon">
           <i class="mdi mdi-account-multiple"></i>
         </span>
         <span class="menu-title">Bookings</span>
         <i class="menu-arrow"></i>
       </a>

     </li>









   </ul>

 </nav>