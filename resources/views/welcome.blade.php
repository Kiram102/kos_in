<!-- /*
* Template Name: Property
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="Untree.co" />


    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap5" />

    <link rel="icon" type="image/x-icon" href="{{asset('assets/img/favicon/favicon.ico')}}" />  

    <title>Kos-in</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link
      href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="{{asset('assetss/fonts/icomoon/style.css')}}" />
    <link rel="stylesheet" href="{{asset('assetss/fonts/flaticon/font/flaticon.css')}}" />

    <link rel="stylesheet" href="{{asset('assetss/css/tiny-slider.css')}}" />
    <link rel="stylesheet" href="{{asset('assetss/css/aos.css')}}" />
    <link rel="stylesheet" href="{{asset('assetss/css/style.css')}}" />

    	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.6/dist/leaflet.css">
      <script type="importmap">
        {"imports": {"leaflet": "https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.6/dist/leaflet.js"}}
      </script>


  </head>
  <body>
    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close">
          <span class="icofont-close js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>

    <nav class="site-nav">
      <div class="container">
        <div class="menu-bg-wrap">
          <div class="site-navigation">
            <a href="index.html" class="logo m-0 float-start">Kos-in</a>

            <ul
              class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end"
            >
              <li class="active"><a href="index.html">Home</a></li>

              <li class="active"><a href="services.html">Klasifikasi Kamar</a></li>
  
              <li class="active"><a href="contact.html">Contact Us</a></li>

              @auth
                <li class="active "><a class="btn btn-danger" href="{{route('logout')}}">Log Out</a></li>
              @endauth
              @guest
                <li class="active "><a class="btn btn-success text-white" href="{{route('login')}}">Login</a></li>
              @endguest
            </ul>

            <a
              href="#"
              class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
              data-toggle="collapse"
              data-target="#main-navbar"
            >
              <span></span>
            </a>
          </div>
        </div>
      </div>
    </nav>

    <div class="hero">
      <div class="hero-slide">
        @if (!empty($data['jumbo']))
                  @foreach ($data['jumbo'] as $r)
                  <div
          class="img overlay"
          style="background-image: url({{asset('storage/' . $r->gambar)}})"
        ></div>
        @endforeach
        @endif



      </div>

      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-9 text-center">
            <h1 class="heading" data-aos="fade-up">
              Nyaman seperti dirumah sendiri
            </h1>
            <h1 class="heading" data-aos="fade-up">
              Kos bersih, fasilitas lengkap dan siap huni
            </h1>
          </div>
        </div>
      </div>
    </div>

    <div class="section">
      <div class="container">
        <div class="row  align-items-center">
          <div class="col-lg-6">
            <h2 class="font-weight-bold text-primary heading">
              Klasifikasi Kamar
            </h2>
          </div>

        </div>
        {{-- <div class="row">
          <div class="col-12">
            <div class="property-slider-wrap">
              <div class="property-slider">
                <div class="property-item">
                  <a href="property-single.html" class="img d-block w-100">
                    <img src="{{asset('storage/' . $data['roomb']->gambar)}}"   alt="Image" class="img-fluid" />
                  </a>

                  <div class="property-content">
                    <div class="price mb-2"><span>Rp{{number_format($data['roomb']->harga, 0, ',' , '.')}}</span></div>
                    <div>
                      <span class="city d-block mb-3">Kamar {{$data['roomb']->tier}}</span>

                      <div class="specs d-flex mb-4">
                        <span class="d-block d-flex align-items-center me-3">
                          <span class="icon-bed me-2"></span>
                          <span class="caption">1 beds</span>
                        </span>
                        <span class="d-block d-flex align-items-center">
                          <span class="icon-wifi me-2"></span>
                          <span class="caption">wifi</span>
                        </span>
                      </div>


                    </div>
                  </div>
                </div>
                <!-- .item -->

                <div class="property-item">
                  <a href="property-single.html" class="img d-block w-100">
                    <img src="{{asset('storage/' . $data['roomp']->gambar)}}"   alt="Image" class="img-fluid" />
                  </a>

                  <div class="property-content">
                    <div class="price mb-2"><span>Rp{{number_format($data['roomp']->harga, 0, ',' , '.')}}</span></div>
                    <div>
                      <span class="city d-block mb-3">Kamar {{$data['roomp']->tier}}</span>

                      <div class="specs d-flex mb-4">
                        <span class="d-block d-flex align-items-center me-3">
                          <span class="icon-bed me-2"></span>
                          <span class="caption">1 beds</span>
                        </span>
                        <span class="d-block d-flex align-items-center">
                          <span class="icon-wifi me-2"></span>
                          <span class="caption">wifi</span>
                        </span>
                      </div>


                    </div>
                  </div>
                </div>
                <!-- .item -->

                <div class="property-item">
                  <a href="property-single.html" class="img d-block w-100">
                    <img src="{{asset('storage/' . $data['roomu']->gambar)}}"   alt="Image" class="img-fluid" />
                  </a>

                  <div class="property-content">
                    <div class="price mb-2"><span>Rp{{number_format($data['roomu']->harga, 0, ',' , '.')}}</span></div>
                    <div>
                      <span class="city d-block mb-3">Kamar {{$data['roomu']->tier}}</span>

                      <div class="specs d-flex mb-4">
                        <span class="d-block d-flex align-items-center me-3">
                          <span class="icon-bed me-2"></span>
                          <span class="caption">2 beds</span>
                        </span>
                        <span class="d-block d-flex align-items-center me-3">
                          <span class="icon-wifi me-2"></span>
                          <span class="caption">wifi</span>
                        </span>
                        <span class="d-block d-flex align-items-center">
                          <span class="icon-tv me-2"></span>
                          <span class="caption">tv</span>
                        </span>
                      </div>


                    </div>
                  </div>
                </div>

                <!-- .item -->
              </div>

              <div
                id="property-nav"
                class="controls"
                tabindex="0"
                aria-label="Carousel Navigation"
              >
                <span
                  class="prev"
                  data-controls="prev"
                  aria-controls="property"
                  tabindex="-1"
                  >Prev</span
                >
                <span
                  class="next"
                  data-controls="next"
                  aria-controls="property"
                  tabindex="-1"
                  >Next</span
                >
              </div>
            </div>
          </div>
        </div> --}}
      </div>
    </div>

        <div class="section pt-0">
      <div class="container">
                    <h4 class="font-weight-bold text-primary heading">
              Basic Room
            </h4>
        <div class="row justify-content-between mb-5">
          <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2">
            
            <div class="img-about dots">
              @if (!empty($data['roomb']))
                 <img src="{{asset('storage/' . $data['roomb']->gambar)}}" alt="Image" class="img-fluid" />
              @endif
             
            </div>
          </div>
          <div class="col-lg-4">
            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-home2"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Fasilitas</h3>
                <p class="text-black-50">
                                @if (!empty($data['roomb']))
                  @foreach ($data['roomb']->fasilitas as $fasilitas)
                 {{$fasilitas->nama_fasilitas}},
                   @endforeach
              @endif

                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-person"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Kapasitas Tinggal</h3>
                <p class="text-black-50">
                  2 orang
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-money"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Harga Per Bulan</h3>
                <p class="text-black-50">
                  @if (!empty($data['roomb']))
                                      Rp{{number_format($data['roomb']->harga, 0, ',' , '.')}}
                  @endif

                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="section pt-0">
      <div class="container">
                      
        <div class="row justify-content-between mb-5">
          <div class="col-lg-7 mb-5 mb-lg-0">
            <div class="img-about dots">
              @if ($data['roomp'])
                   <img src="{{asset('storage/' . $data['roomp']->gambar)}}" alt="Image" class="img-fluid" />
              @endif
           
            </div>
          </div>
          <div class="col-lg-4">
             <h4 class="font-weight-bold text-primary heading">
              Premium Room
            </h4>
            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-home2"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Fasilitas</h3>
                <p class="text-black-50">
                  @if ($data['roomp'])
                                     @foreach ($data['roomp']->fasilitas as $fasilitas)
                 {{$fasilitas->nama_fasilitas}},
                   @endforeach 
                  @endif

                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-person"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Kapasitas Tinggal</h3>
                <p class="text-black-50">
                 3 orang
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-money"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Harga Per Bulan</h3>
                <p class="text-black-50">
                  @if (!empty($data['roomp']))
                    Rp{{number_format($data['roomp']->harga, 0, ',' , '.')}}
                  @endif
                  
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

            <div class="section pt-0">
      <div class="container">
                     <h4 class="font-weight-bold text-primary heading">
              Ultra Room
            </h4>
        <div class="row justify-content-between mb-5">
          <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2">
            <div class="img-about dots">
              @if (!empty($data['roomu']))
                 <img src="{{asset('storage/' . $data['roomu']->gambar)}}" alt="Image" class="img-fluid" />
              @endif
             
            </div>
          </div>
          <div class="col-lg-4">
            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-home2"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Fasilitas</h3>
                <p class="text-black-50">
                  @if (!empty($data['roomu']))
                                      @foreach ($data['roomu']->fasilitas as $fasilitas)
                 {{$fasilitas->nama_fasilitas}},
                   @endforeach
                  @endif

                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-person"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Kapasitas Tinggal</h3>
                <p class="text-black-50">
                  3 orang
                </p>
              </div>
            </div>

            <div class="d-flex feature-h">
              <span class="wrap-icon me-3">
                <span class="icon-money"></span>
              </span>
              <div class="feature-text">
                <h3 class="heading">Harga Per Bulan</h3>
                <p class="text-black-50">
                  @if (!empty($data['roomu']))
                    Rp{{number_format($data['roomu']->harga, 0, ',' , '.')}}
                  @endif

                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

        <div class="section">
      <div class="row justify-content-center footer-cta" data-aos="fade-up">
        <div class="col-lg-7 mx-auto text-center">
          <h2 class="mb-4">Tertarik? Tekan Tombol Ini</h2>
          <p>
            <a
              href="https://wa.me/62821153091"
              target="_blank"
              class="btn btn-primary text-white py-3 px-4"
              >Lets Go!!!!</a
            >
          </p>
        </div>
        <!-- /.col-lg-7 -->
      </div>
      <!-- /.row -->
    </div>


    <section class="container py-5" id="contact">
  <h2 class="text-center mb-5">Contact Us</h2>
  
  <div class="row g-4">
    <!-- Form -->
    <div class="col-lg-6">
      <form>
        <div class="mb-3">
          <label for="name" class="form-label">Nama</label>
          <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" placeholder="Masukkan email Anda">
        </div>
        <div class="mb-3">
          <label for="message" class="form-label">Pesan</label>
          <textarea class="form-control" id="message" rows="5" placeholder="Tulis pesan Anda di sini"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
      </form>
    </div>

    <!-- Google Maps -->
    <div class="col-lg-6 ">
      <div style="height:100%">
        <div id="map" style="height: 400px"></div>
      </div>
    </div>
  </div>

  <!-- Horizontal Contact Info -->
  <div class="row text-center mt-5 gy-4">
    <div class="col-md-3 col-6">
      <i class="bi bi-telephone-fill fs-4 text-primary"></i>
      <p class="mb-0">+62 812-3456-7890</p>
    </div>
    <div class="col-md-3 col-6">
      <i class="bi bi-envelope-fill fs-4 text-primary"></i>
      <p class="mb-0">info@example.com</p>
    </div>
    <div class="col-md-3 col-6">
      <i class="bi bi-instagram fs-4 text-primary"></i>
      <p class="mb-0">@namakamu</p>
    </div>
    <div class="col-md-3 col-6">
      <i class="bi bi-facebook fs-4 text-primary"></i>
      <p class="mb-0">Facebook Page</p>
    </div>
  </div>
</section>

    







    <div class="site-footer">
      <div class="container">

        <!-- /.row -->

        <div class="row mt-5">
          <div class="col-12 text-center">
            <!-- 
              **==========
              NOTE: 
              Please don't remove this copyright link unless you buy the license here https://untree.co/license/  
              **==========
            -->

            <p>
              Copyright &copy;
              <script>
                document.write(new Date().getFullYear());
              </script>
              . All Rights Reserved. &mdash; Designed with love 
      
            </p>
   
          </div>
        </div>
      </div>
      <!-- /.container -->
    </div>
    <!-- /.site-footer -->

    <!-- Preloader -->
    <div id="overlayer"></div>
    <div class="loader">
      <div class="spinner-border" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <script src="{{asset('assetss/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assetss/js/tiny-slider.js')}}"></script>
    <script src="{{asset('assetss/js/aos.js')}}"></script>
    <script src="{{asset('assetss/js/navbar.js')}}"></script>
    <script src="{{asset('assetss/js/counter.js')}}"></script>
    <script src="{{asset('assetss/js/custom.js')}}"></script>
<script type="module">
	import {LeafletMap, TileLayer, Marker, Circle, Polygon, Popup} from 'leaflet';

	const map = new LeafletMap('map').setView([-6.988038057244553, 107.56670260665271],15);

	const tiles = new TileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
		maxZoom: 19,
		attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
	}).addTo(map);

  const marker = new Marker([-6.988038057244553, 107.56670260665271]).bindPopup('Lokasi Kos').addTo(map);

	// const marker = new Marker([51.5, -0.09]).addTo(map)
	// 	.bindPopup('<b>Hello world!</b><br />I am a popup.').openPopup();

	// const circle = new Circle([51.508, -0.11], {
	// 	color: 'red',
	// 	fillColor: '#f03',
	// 	fillOpacity: 0.5,
	// 	radius: 500
	// }).addTo(map).bindPopup('I am a circle.');

	// const polygon = new Polygon([
	// 	[51.509, -0.08],
	// 	[51.503, -0.06],
	// 	[51.51, -0.047]
	// ]).addTo(map).bindPopup('I am a polygon.');


	// const popup = new Popup()
	// 	.setLatLng([51.513, -0.09])
	// 	.setContent('I am a standalone popup.')
	// 	.openOn(map);

	// function onMapClick(e) {
	// 	popup
	// 		.setLatLng(e.latlng)
	// 		.setContent(`You clicked the map at ${e.latlng.toString()}`)
	// 		.openOn(map);
	// }


</script>
  </body>
</html>
