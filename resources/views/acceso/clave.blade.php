<x-guest-layout titulo="{{ $obligatorio ? 'Crea tu contraseña' : 'Cambiar contraseña' }}">
    <p class="ui-antetitulo">Tu cuenta</p>
    <h1 class="ui-titulo">{{ $obligatorio ? 'Crea tu contraseña' : 'Cambiar contraseña' }}</h1>

    @if ($obligatorio)
        <p class="ui-texto-gris mt-chico">Antes de continuar, crea una contraseña que solo tú conozcas. La usarás desde ahora para entrar con <strong>{{ auth()->user()->email }}</strong>.</p>
    @else
        <p class="ui-texto-gris mt-chico">Escribe tu contraseña actual y la nueva.</p>
    @endif

    <form method="POST" action="{{ route('clave.actualizar') }}" class="ui-form mt-amplio">
        @csrf
        @method('PUT')

        @unless ($obligatorio)
            <div class="ui-campo @error('clave_actual') ui-campo-error @enderror">
                <label for="clave_actual">Contraseña actual</label>
                <input id="clave_actual" type="password" name="clave_actual" class="ui-control" required autocomplete="current-password">
                @error('clave_actual')<p class="ui-error-campo">{{ $message }}</p>@enderror
            </div>
        @endunless

        <div class="ui-campo @error('clave') ui-campo-error @enderror">
            <label for="clave">Nueva contraseña</label>
            <input id="clave" type="password" name="clave" class="ui-control" required minlength="8" autocomplete="new-password" @if ($obligatorio) autofocus @endif>
            <p class="ui-ayuda">Mínimo 8 caracteres.{{ auth()->user()->estudiante ? ' No uses tu código estudiantil.' : '' }}</p>
            @error('clave')<p class="ui-error-campo">{{ $message }}</p>@enderror
        </div>

        <div class="ui-campo">
            <label for="clave_confirmation">Repite la nueva contraseña</label>
            <input id="clave_confirmation" type="password" name="clave_confirmation" class="ui-control" required minlength="8" autocomplete="new-password">
        </div>

        <div class="ui-acciones justify-between">
            @unless ($obligatorio)
                <a class="ui-enlace text-chico" href="{{ route('dashboard') }}">Volver</a>
            @endunless
            <button type="submit" class="ui-btn ui-btn-primario ml-auto">Guardar contraseña</button>
        </div>
    </form>
</x-guest-layout>
