 <nav class="navbar navbar-expand-lg bg-body-tertiary">
     <div class="container-fluid">
         <a class="navbar-brand" href="#"><i class="fa-solid fa-earth-asia"></i>{{ $title }}</a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
             aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
             <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="navbarNav">
             <ul class="navbar-nav w-100">
                 <li class="nav-item">
                     <a class="nav-link active" aria-current="page" href="{{ route('home') }}"><i
                             class="fa-solid fa-house-chimney"></i>Home</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="{{ route('peta') }}"><i
                             class="fa-solid fa-location-crosshairs"></i>Peta</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="{{ route('tabel') }}"><i class="fa-solid fa-table-list"></i>Tabel</a>
                 </li>
                 <li class="nav-item">
                     <a class="nav-link" href="#" id="btnTentang"><i class="fa-solid fa-circle-info"></i>
                         Tentang</a>
                 </li>
                 @guest
                 <li class="nav-item bg-primary rounded ms-auto">
                     <a class="nav-link text-white" href="{{ route('login') }}" id="btnTentang">
                         <i class="fa-solid fa-circle-user"></i> Login
                     </a>
                 </li>
                 @endguest
                 @auth
                     <li class="nav-item bg-danger rounded ms-auto">
                         <form action="{{ route('logout') }}" method="post">
                             @csrf
                             <button class="nav-link text-white" type="submit">
                                 <i class="fa-solid fa-right-from-bracket"></i> Logout
                             </button>
                         </form>
                     </li>
                 @endauth
             </ul>
         </div>
     </div>
 </nav>
