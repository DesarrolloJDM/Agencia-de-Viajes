@extends('layouts.public')

@section('content')

  <x-public.breadcumb 
      title="nacionales"
  />
  
  <section class="onlyBooker_sectionvertical onlyBookerfixed_vertical py-4 py-md-5">
    <div class="container">
      <div id="ptw-container" class="ptw-vertical-search bookerContainer-vertical">
        <script 
          type="text/javascript" 
          src="https://widgets.priceres.com.mx/travel-agencyweb/jsonpBooker/startWidget?container=ptw-container&UseConfigs=false&WhiteLabelId=viaja-tus-sueños"
        ></script>
      </div>
    </div>
  </section>
@endsection