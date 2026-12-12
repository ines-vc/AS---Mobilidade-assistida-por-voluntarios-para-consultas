{{-- Campos do pedido de transporte (UC-01), partilhados pelo Portal e pela área do utente (UC-15). --}}
@php($fieldClass = 'w-full rounded-lg border px-3 py-3')
@php($cls = fn ($campo) => $fieldClass.' '.($errors->has($campo) ? 'border-red-600' : 'border-slate-400'))
<div class="grid gap-5 sm:grid-cols-3">
    <div>
        <label for="data" class="mb-1 block font-semibold">Data da consulta</label>
        <input id="data" name="data" type="date" value="{{ old('data') }}" required class="{{ $cls('data') }}" data-testid="campo-data">
        @error('data')<p class="mt-1 text-red-700">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="hora" class="mb-1 block font-semibold">Hora da consulta</label>
        <input id="hora" name="hora" type="time" value="{{ old('hora') }}" required class="{{ $cls('hora') }}" data-testid="campo-hora">
    </div>
    @php($semLocalizacao = $utente->latitude === null || $utente->longitude === null)
    <div>
        <label for="hora_recolha" class="mb-1 block font-semibold">{{ $semLocalizacao ? 'Hora de recolha' : 'Antecipar a recolha (opcional)' }}</label>
        <input id="hora_recolha" name="hora_recolha" type="time" value="{{ old('hora_recolha') }}" @required($semLocalizacao)
               class="{{ $cls('hora_recolha') }}" aria-describedby="ajuda-recolha" data-testid="campo-hora-recolha">
        <p id="ajuda-recolha" class="mt-1 text-base text-slate-600" data-testid="ajuda-recolha">
            @if ($semLocalizacao)
                A morada não tem localização: indique a hora. O pedido fica sob validação da IPSS.
            @else
                Calculada automaticamente ({{ config('mobiassiste.recolha_margem_minutos') }} min antes da consulta + tempo de viagem). Só pode ser antecipada.
            @endif
        </p>
        @error('hora_recolha')<p class="mt-1 text-red-700" data-testid="erro-hora_recolha">{{ $message }}</p>@enderror
    </div>
</div>
<div>
    <label for="unidade_saude_id" class="mb-1 block font-semibold">Unidade de saúde</label>
    <select id="unidade_saude_id" name="unidade_saude_id" required class="{{ $cls('unidade_saude_id') }}" data-testid="campo-unidade">
        @foreach ($unidades as $unidade)
            <option value="{{ $unidade->id }}" @selected(old('unidade_saude_id') == $unidade->id)>{{ $unidade->nome }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="numero_consulta" class="mb-1 block font-semibold">Nº da consulta (atribuído pela unidade de saúde)</label>
    <input id="numero_consulta" name="numero_consulta" value="{{ old('numero_consulta') }}" required class="{{ $cls('numero_consulta') }}" data-testid="campo-numero-consulta">
</div>
<div>
    <label for="ponto_recolha" class="mb-1 block font-semibold">Ponto de recolha</label>
    <input id="ponto_recolha" name="ponto_recolha" value="{{ old('ponto_recolha', $utente->morada_recolha) }}" required class="{{ $cls('ponto_recolha') }}" data-testid="campo-ponto-recolha">
</div>
<div>
    <label for="condicionantes" class="mb-1 block font-semibold">Condicionantes físicas/médicas</label>
    <input id="condicionantes" name="condicionantes" value="{{ old('condicionantes', $utente->condicionantes) }}" class="{{ $cls('condicionantes') }}" data-testid="campo-condicionantes">
</div>

{{-- A2 Consulta recorrente (BR-08) --}}
<fieldset class="rounded-xl border border-slate-300 p-4" data-testid="recorrencia">
    <legend class="px-1 font-semibold">A consulta é recorrente?</legend>
    <div class="flex flex-wrap gap-6">
        <label class="flex items-center gap-2"><input type="radio" name="recorrente" value="0" class="h-6 w-6" @checked(old('recorrente', '0') === '0') data-testid="recorrente-nao"> Não</label>
        <label class="flex items-center gap-2"><input type="radio" name="recorrente" value="1" class="h-6 w-6" @checked(old('recorrente') === '1') data-testid="recorrente-sim"> Sim</label>
    </div>
    <div id="campos-recorrencia" class="mt-4 grid gap-5 sm:grid-cols-2">
        <div>
            <label for="periodicidade" class="mb-1 block font-semibold">Repete-se</label>
            <select id="periodicidade" name="periodicidade" class="{{ $cls('periodicidade') }}" data-testid="campo-periodicidade">
                @foreach (config('mobiassiste.periodicidades') as $valor => $rotulo)
                    <option value="{{ $valor }}" @selected(old('periodicidade') === $valor)>{{ $rotulo }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="data_fim" class="mb-1 block font-semibold">Até (data-limite)</label>
            <input id="data_fim" name="data_fim" type="date" value="{{ old('data_fim') }}" class="{{ $cls('data_fim') }}" data-testid="campo-data-fim">
            @error('data_fim')<p class="mt-1 text-red-700" data-testid="erro-data_fim">{{ $message }}</p>@enderror
        </div>
    </div>
</fieldset>
<script>
    (() => {
        const campos = document.getElementById('campos-recorrencia');
        const atualizar = () => campos.hidden = !document.querySelector('[name="recorrente"][value="1"]').checked;
        document.querySelectorAll('[name="recorrente"]').forEach((r) => r.addEventListener('change', atualizar));
        atualizar();
    })();
</script>
