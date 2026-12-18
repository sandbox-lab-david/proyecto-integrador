@props(['modulo'])

<header class="ui-barra">
    <img src="{{ asset('images/logo-uees.png') }}" alt="Universidad Espíritu Santo">
    <span class="ui-barra-titulo">{{ $modulo }}</span>
    <div class="ml-auto flex items-center gap-medio">
        @auth
            @unless (auth()->user()->debe_cambiar_clave)
                <x-campana-notificaciones />
            @endunless
            <span class="hidden sm:inline text-chico text-gris">{{ auth()->user()->name }}</span>
            @unless (request()->routeIs('clave.*'))
                <a class="ui-enlace text-chico whitespace-nowrap" href="{{ route('clave.editar') }}"><span class="sm:hidden">Contraseña</span><span class="hidden sm:inline">Cambiar contraseña</span></a>
            @endunless
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="ui-btn ui-btn-quieto ui-btn-chico">Cerrar sesión</button>
            </form>
        @else
            @if (Route::has('login'))
                <a class="ui-enlace text-chico" href="{{ route('login') }}">Iniciar sesión</a>
            @endif
        @endauth
    </div>
</header>
