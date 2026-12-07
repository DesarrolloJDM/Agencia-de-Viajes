@extends('layouts.public')

@section('content')
    <x-public.breadcumb 
        title="Artículos"
    />

     <!-- Blog Content Area Start -->
  <div class="vs-blog-wrapper space-top space-extra-bottom">
    <div class="container">
      <div class="row gx-30">
        <div class="col-lg-8">

          <x-public.blog-single />
          <x-public.blog-single />
          <x-public.blog-single />
          
          <div class="vs-pagination">
            <ul>
              <li><a href="#"><i class="fas fa-chevron-left"></i></a></li>
              <li><a href="#">1</a></li>
              <li><a href="#">2</a></li>
              <li><a href="#">3</a></li>
              <li><a href="#"><i class="fas fa-chevron-right"></i></a></li>
            </ul>
          </div>
        </div>

        <x-public.search-blog />
        <x-public.socialmedia-blogs />
      </div>
    </div>
  </div>
  <!-- Blog Content Area End -->
@endsection