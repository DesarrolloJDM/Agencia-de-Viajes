@extends('layouts.public')

@section('content')
    <x-public.breadcumb 
        title="blog"
    />

    <!-- Blog details Content Area Start -->
  <div class="vs-blog-wrapper vs-blog-details space-top space-extra-bottom">
    <div class="container">
      <div class="row gx-30">
        {{-- Articulo Inicio --}}
        <div class="col-lg-8">
          <div class="vs-blog blog-single">
            <div class="blog-img">
              <img src="{{ asset('images/blog-comodin.png') }}" alt="blog image">
            </div>
            <div class="blog-content">
              <h2 class="blog-title">
                Titulo Articulo
                </h2>
              <div class="blog-meta">
                <a href="blog.html"><i class="far fa-calendar"></i>24 Feb, 2022</a>
                <a href="blog.html"><i class="fal fa-user"></i>by admin</a>
              </div>
              <p>Nulla porttitor accumsan tincidunt. Curabitur aliquet quam id dui posuere blandit. Vestibulum ac diam
                sit amet for a quam vehicula elementum sed sit amet dui. Donec sollicitudin molestie malesuada. Donec
                sollicitudin molestie malesuada. Proin eget tortor risus. Quisque velit nisi, pretium ut lacinia in,
                elementum id enim. Pellentesque in ipsum id orci porta dapibus. Vestibulum ac diam sit amet quam
                vehicula elementum sed sit amet dui. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque
                velit nisi, pretium ut lacinia in, elementum id enim. Pellentesque in ipsum id orci porta dapibus.
                Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui. Lorem ipsum dolor sit amet,
                consectetur adipiscing ipsum dolor sit amet, consectetur elit.
                </p>
            

              
              
            
              <div class="post-pagination">
                <div class="row justify-content-between align-items-center">
                  <div class="col">
                    <div class="post-pagi-box prev">
                      <a href="blog-details.html"><img src="assets/img/blog/page-1-1.jpg" alt="pagi"></a>
                      <a href="blog-details.html" class="pagi-title">Anterior</a>
                    </div>
                  </div>
                  <div class="col-auto d-none d-sm-block">
                    <a href="blog.html" class="pagi-icon"><i class="fas fa-th"></i></a>
                  </div>
                  <div class="col">
                    <div class="post-pagi-box next">
                      <a href="blog-details.html"><img src="assets/img/blog/page-1-2.jpg" alt="pagi"></a>
                      <a href="blog-details.html" class="pagi-title">Siguiente</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        {{-- Articulo Fin --}}

        

            

           
            <x-public.search-blog />
           
           <x-public.socialmedia-blogs />

          </div>
        </div>
      </div>
    </div>
  </div>
@endsection