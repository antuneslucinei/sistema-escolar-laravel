<x-layout>
    <div class="container-fluid">
        <div class="row">

            <div class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">
                <h2 class="my-0">
                    <span class="font-weight-bold">Visualizar</span> - Tipo de Disciplina
                </h2>
            </div>

            <div class="col-12">
                @include('tipo_conteudo._form', [
                    'visualizar' => true
                ])
            </div>

        </div>
    </div>
</x-layout>