<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="description" content="" />
<meta name="author" content="" />
<title>Reservasi Online</title>
<link rel="icon" type="image/x-icon" href="assets/dariza.jpg" />
<link href="css/styles.css" rel="stylesheet" />

<style>
.hero-slider{
    background-size: cover;
    background-position: center;
    transition: background-image 1s ease-in-out;
    position: relative;
}
.hero-slider::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.55);
}
.hero-slider > *{
    position:relative;
    z-index:2;
    color:white;
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
<div class="container-fluid">
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03">
<span class="navbar-toggler-icon"></span>
</button>
<div class="collapse navbar-collapse" id="navbarTogglerDemo03">
<ul class="navbar-nav me-auto mb-2 mb-lg-0 mx-auto">
@if (!Auth::check())

@else
<li class="nav-item"><a class="nav-link" href="{{ route('logout') }}">Logout</a></li>
@endif
</ul>
</div>
</div>
</nav>

<!-- HERO -->
<div id="heroSlider" class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center hero-slider">
<div class="col-md-5 p-lg-5 mx-auto my-3">
<h1 class="display-4 fw-normal">Booking Online GOR</h1>
<p class="fw-normal">Cek Ketersediaan - Reservasi - Bayar - Main - Jangan lupa Istirahat</p>
@if (!Auth::check())
<button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#loginModal">Login / Daftar</button>
@endif
</div>
</div>

<div class="container">
@if (session()->has('registrasi'))
<div class="alert alert-warning alert-dismissible fade show">{{ session('registrasi') }}</div>
@endif
@if (session()->has('success_reset_password'))
<div class="alert alert-warning alert-dismissible fade show">{{ session('success_reset_password') }}</div>
@endif
@if (session()->has('error'))
<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}</div>
@endif

@if (Auth::check() && Auth::user()->role == 0)
<div class="alert alert-warning">
Anda telah login sebagai <b>{{ Auth::user()->name }}</b> <a class="btn btn-success" href="{{ route('member.index') }}">Mulai Menyewa</a>
</div>
@elseif (Auth::check() && Auth::user()->role != 0)
<div class="alert alert-warning">
Admin (<b>{{ Auth::user()->name }}</b>) <a class="btn btn-success" href="{{ route('admin.index') }}">Halaman Admin</a>
</div>
@endif

<div class="row mx-3">
@if (request()->get('search') == null)
<div class="d-flex w-100 justify-content-start mb-4 mt-2" style="overflow:auto">
<div class="btn-group">
<a class="btn {{ request('kategori')==null?'btn-secondary':'btn-outline-secondary' }}" href="{{ route('member.index') }}">Semua</a>
@foreach($categories as $cat)
<a class="btn {{ request('kategori')==$cat->id?'btn-secondary':'btn-outline-secondary' }}" href="?kategori={{ $cat->id }}">{{ $cat->nama_kategori }}</a>
@endforeach
</div>
</div>
@endif

<form>
<div class="input-group mb-3">
<input type="text" class="form-control" name="search" placeholder="Cari Yang Anda Butuhkan">
<button class="btn btn-secondary">Cari</button>
</div>
</form>
</div>

<div class="row row-cols-sm-2 row-cols-lg-6 g-2 mb-5 mx-3">
@foreach($alats as $alat)
<div class="col-6">
<div class="card h-100">
<img class="card-img-top" src="{{ url('') }}/images/{{ $alat->gambar }}">
<div class="card-body">
<span class="badge bg-warning">{{ $alat->category->nama_kategori }}</span>
<h6>{{ $alat->nama_alat }}</h6>
</div>
<ul class="list-group list-group-flush">
<li class="list-group-item">@money($alat->harga24)<span class="float-end">3 Jam</span></li>
<li class="list-group-item">@money($alat->harga12)<span class="float-end">2 Jam</span></li>
<li class="list-group-item">@money($alat->harga6)<span class="float-end">1 Jam</span></li>
</ul>
<div class="card-footer">
<a href="{{ route('home.detail',['id'=>$alat->id]) }}" class="btn btn-sm btn-secondary">Detail</a>
</div>
</div>
</div>
@endforeach
</div>

</div>

<footer class="py-5 bg-dark">
    <div class="container px-4">
        <p class="m-0 text-center text-white">
            &copy; {{ date('Y') }} Rental Online Lapangan
        </p>
    </div>
</footer>

<!-- MODAL LOGIN (ASLI, TIDAK DIPINDAH) -->
<div class="modal fade" id="loginModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
<div class="modal-content">
<div class="modal-header">
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<div class="text-center mb-3">
<h5>Nikmati kemudahan dalam melakukan reservasi</h5>
<a href="{{ route('daftar') }}" class="btn btn-success">Daftar Sekarang</a>
</div>
@include('partials.login')
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const hero = document.getElementById("heroSlider");
const images = [
"/images/slider/dariza.jpg",
"/images/slider/lap1b.jpeg",
"/images/slider/lap2b.jpeg",
"/images/slider/lap3b.jpeg",
];
let i = 0;
function slideBg(){
hero.style.backgroundImage = `url('${images[i]}')`;
i = (i+1) % images.length;
}
slideBg();
setInterval(slideBg,4000);
</script>

</body>
</html>
