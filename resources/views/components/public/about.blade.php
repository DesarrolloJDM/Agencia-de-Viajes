@php
  //año, mes, dia
  $timezone = new \DateTimeZone(config('app.timezone', 'UTC'));
  $startedAt = new \DateTimeImmutable('2018-11-11', $timezone);
  $today = new \DateTimeImmutable('today', $timezone);

  $experienceYears = $today < $startedAt ? 0 : $startedAt->diff($today)->y;
@endphp

<section class="space">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="image-box1">
                    <img class="img1" src="{{ asset('images/mainpic.jpeg') }}" alt="image1">
                    <img class="img2" src="{{ asset('images/nosotros-2.png') }}" alt="image2">
                    <div class="media-box1">
                        <span class="media-info">
                          {{ $experienceYears }} {{ $experienceYears === 1 ? 'año' : 'años' }}
                        </span>
                        <p class="media-text">De Experiencia</p>
                    </div>
                    <div class="media-box2">
                        <span class="media-info">5,000+</span>
                        <p class="media-text">Clientes Felices</p>
                    </div>
                </div>
      </div>
      <div class="col-lg-5">
        <div class="about-content">
          <div class="title-area">
            <span class="sec-subtitle">Viaja Tus Sueños</span>
            <h2 class="sec-title h1">Creamos experiencias de viaje pensadas para ti</h2>
            <p class="sec-text">
              En Viaja Tus Sueños creemos que cada viaje comienza con una ilusión. Por eso, te ayudamos a encontrar 
              destinos, paquetes y experiencias que se adapten a tu estilo, presupuesto y forma de viajar.
              Nuestro objetivo es que disfrutes cada etapa del viaje, desde la planeación hasta el regreso a casa, 
              con la confianza de tener un equipo que te acompaña en todo momento.
            </p>
          </div>
          <ul class="about-list1">
            <li>Paquetes de viaje personalizados.</li>
            <li>Asesoría antes y durante tu viaje.</li>
            <li>Destinos nacionales e internacionales.</li>
            <li>Experiencias para familias, parejas y grupos.</li>
            <li>Atención cercana y confiable.</li>
            <li>Viajes diseñados según tu presupuesto.</li>
          </ul>
          <a href="{{ route('international') }}" class="vs-btn style4">Ver paquetes</a>
        </div>
      </div>
    </div>
  </div>
</section>

@php
    $benefits = [
        [
            'icon' => 'fa-shield-alt',
            'text' => 'Viaja Tus Sueños es una empresa legalmente establecida, contamos con registro nacional y estatal de turismo y registro ante el SAT.',
        ],
        [
            'icon' => 'fa-map-marked-alt',
            'text' => 'Conocemos una amplia variedad de destinos.',
        ],
        [
            'icon' => 'fa-handshake',
            'text' => 'Tenemos una amplia variedad de proveedores dentro y fuera del país.',
        ],
        [
            'icon' => 'fa-headset',
            'text' => 'Asistencia personalizada antes, durante y posterior al viaje.',
        ],
        [
            'icon' => 'fa-graduation-cap',
            'text' => 'Nos capacitamos constantemente.',
        ],
        [
            'icon' => 'fa-tags',
            'text' => 'Contamos con las mejores tarifas en el mercado, además de promociones exclusivas de ventas especiales y outlets.',
        ],
    ];
@endphp

<section class="space">
    <div class="container">
        <div class="text-center mb-4">
            <span class="sec-subtitle">Viaja Tus Sueños</span>
            <h2 class="sec-title h1">¿POR QUÉ VIAJAR CON NOSOTROS?</h2>
        </div>

        <ul class="travel-benefits__grid">
            @foreach ($benefits as $benefit)
                <li class="travel-benefits__item bg-info border border-info text-white">
                    <i class="fas {{ $benefit['icon'] }} travel-benefits__icon"
                       aria-hidden="true"></i>

                    <p class="mb-0 text-white">{{ $benefit['text'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
{{-- <section class="space">
  <div class="container">
    <div class="row align-items-center">
      <span class="sec-subtitle text-center">Viaja Tus Sueños</span>
      <h2 class="sec-title h1 text-center">
        ¿POR QUÉ VIAJAR CON NOSOTROS?
      </h2>
      <div class="col-lg-6">
        <div class="about-content">
          <div class="card mb-4 bg-info border border-info">
            <div class="card-body">
              <div class="card-text text-white">
                Viaja Tus Sueños es una empresa legalmente establecida, contamos con registro nacional y estatal de turismo y registro ante el SAT.
              </div>
            </div>
          </div>
          <div class="card mb-4 bg-info border border-info">
            <div class="card-body">
              <div class="card-text text-white">
                Tenemos una amplia variedad de proveedores dentro y fuera del país.
              </div>
            </div>
          </div>
          <div class="card bg-info border border-info">
            <div class="card-body">
              <div class="card-text text-white">
                Nos capacitamos constantemente.
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="about-content">
          <div class="card mb-4 mt-sm-4 mt-lg-0 bg-info border border-info">
            <div class="card-body">
              <div class="card-text text-white">
                Conocemos una amplia variedad de destinos.
              </div>
            </div>
          </div>
          <div class="card mb-4 bg-info border border-info">
            <div class="card-body">
              <div class="card-text text-white">
                Asistencia personalizada antes, durante y posterior al viaje.
              </div>
            </div>
          </div>
          <div class="card bg-info border border-info">
            <div class="card-body">
              <div class="card-text text-white">
                Contamos con las mejores tarifas en el mercado, además de promociones exclusivas de ventas especiales y outlets.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> --}}