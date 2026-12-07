<ul>
    <li>
        <a href={{ route('home') }}>
            Inicio
        </a>
    </li>
    <li class="menu-item-has-children">
        <a href="{{ route('about') }}">
            Nosotros
        </a>
        <ul class="sub-menu">
            <li><a href="{{ route('review') }}">Reseñas</a></li>
            <li><a href="{{ route('blog.entry') }}">Blog</a></li>
            <li><a href="{{ route('blog') }}">Blogs</a></li>
        </ul>
    </li>
    <li class="menu-item-has-children">
        <a href="#">
            Destinos
        </a>
        <ul class="sub-menu">
            <li><a href="{{ route('national') }}">Nacional</a></li>
            <li><a href="{{ route('international') }}">Internacional</a></li>
            <li><a href="{{ route('hospitality') }}">Hotelería</a></li>
        </ul>
    </li>
    <li>
        <a href="{{ route('offers.index') }}">
            Ofertas
        </a>
    </li>
    <li>
        <a href="{{ route('contact') }}">Contacto</a>
    </li>
    <li>
        @auth
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        @endauth
        @guest
            <a href="{{ route('login') }}">Iniciar Sesión</a>
        @endguest
    </li>
</ul>