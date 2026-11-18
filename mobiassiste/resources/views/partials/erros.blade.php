@if ($errors->any())
    <div role="alert" class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-900" data-testid="erros">
        <p class="font-semibold">Corrija os seguintes campos:</p>
        <ul class="mt-2 list-disc pl-6">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif
