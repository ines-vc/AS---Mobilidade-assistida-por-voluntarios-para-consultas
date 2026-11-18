@extends('layouts.app')

@section('titulo', 'Editar perfil')

@section('conteudo')
    <h1 class="mb-6 text-3xl font-bold">Editar perfil — {{ $utente->nome }}</h1>
    @include('partials.erros')

    <form method="POST" action="{{ route('portal.utentes.update', $utente) }}" class="space-y-5 rounded-xl bg-white p-6 shadow" data-testid="form-perfil">
        @csrf
        @method('PUT')
        <div>
            <label for="grau_mobilidade" class="mb-1 block font-semibold">Grau de mobilidade</label>
            <select id="grau_mobilidade" name="grau_mobilidade" class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-grau">
                @foreach ($graus as $grau)
                    <option value="{{ $grau->value }}" @selected(old('grau_mobilidade', $utente->grau_mobilidade->value) === $grau->value)>{{ $grau->rotulo() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="condicionantes" class="mb-1 block font-semibold">Condicionantes físicas/médicas</label>
            <input id="condicionantes" name="condicionantes" value="{{ old('condicionantes', $utente->condicionantes) }}"
                   class="w-full rounded-lg border border-slate-400 px-3 py-3" data-testid="campo-condicionantes"
                   placeholder="ex.: cadeira de rodas não dobrável, requer rampa">
        </div>
        <div>
            <label for="morada_recolha" class="mb-1 block font-semibold">Morada de recolha <span class="text-red-700">(obrigatório)</span></label>
            <input id="morada_recolha" name="morada_recolha" value="{{ old('morada_recolha', $utente->morada_recolha) }}"
                   class="w-full rounded-lg border px-3 py-3 {{ $errors->has('morada_recolha') ? 'border-red-600' : 'border-slate-400' }}"
                   aria-invalid="{{ $errors->has('morada_recolha') ? 'true' : 'false' }}" data-testid="campo-morada">
            @error('morada_recolha')<p class="mt-1 text-red-700" data-testid="erro-morada_recolha">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap gap-3">
            <button class="rounded-lg bg-teal-700 px-5 py-3 text-xl font-semibold text-white hover:bg-teal-800" data-testid="guardar-perfil">Guardar</button>
            <a href="{{ route('portal.utentes.show', $utente) }}" class="rounded-lg border border-slate-400 px-5 py-3 text-xl hover:bg-slate-100" data-testid="cancelar-perfil">Cancelar</a>
        </div>
    </form>
@endsection
