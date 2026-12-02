@extends('layouts.utente')

@section('titulo', 'Perfil de mobilidade')

@section('conteudo')
    <p class="mb-6"><strong>{{ $utente->nome }}</strong></p>
    <form method="POST" action="{{ route('utente.perfil.guardar', $utente) }}" class="space-y-5 rounded-2xl bg-white p-5 shadow" data-testid="form-perfil">
        @csrf
        @method('PUT')
        <div>
            <label for="grau_mobilidade" class="mb-1 block font-semibold">Grau de mobilidade</label>
            <select id="grau_mobilidade" name="grau_mobilidade" class="w-full rounded-xl border border-slate-400 px-3 py-3" data-testid="campo-grau">
                @foreach ($graus as $grau)
                    <option value="{{ $grau->value }}" @selected(old('grau_mobilidade', $utente->grau_mobilidade->value) === $grau->value)>{{ $grau->rotulo() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="condicionantes" class="mb-1 block font-semibold">Condicionantes (ex.: usa andarilho)</label>
            <input id="condicionantes" name="condicionantes" value="{{ old('condicionantes', $utente->condicionantes) }}" class="w-full rounded-xl border border-slate-400 px-3 py-3" data-testid="campo-condicionantes">
        </div>
        <div>
            <label for="morada_recolha" class="mb-1 block font-semibold">Morada de recolha</label>
            <input id="morada_recolha" name="morada_recolha" value="{{ old('morada_recolha', $utente->morada_recolha) }}" class="w-full rounded-xl border border-slate-400 px-3 py-3" data-testid="campo-morada">
            @error('morada_recolha')<p class="mt-1 text-red-700" data-testid="erro-morada_recolha">{{ $message }}</p>@enderror
        </div>
        <button class="w-full rounded-2xl bg-teal-700 px-5 py-4 text-2xl font-bold text-white hover:bg-teal-800" data-testid="guardar-perfil">Guardar</button>
        <a href="{{ route('utente.painel', $utente) }}" class="block rounded-2xl border-2 border-slate-400 px-5 py-4 text-center text-xl" data-testid="cancelar-perfil">Cancelar</a>
    </form>
@endsection
