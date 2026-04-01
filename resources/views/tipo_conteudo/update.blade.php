<x-layout>
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">
                <h2 class="my-0">
                    <span class="font-weight-bold">Editar</span> - Tipo de Conteúdo
                </h2>
            </div>

            <div class="col-12">
                <form action="{{ route('tipo_conteudo.update', $modelTipoConteudo->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('tipo_conteudo._form', [
                        'botao' => 'Atualizar',
                    ])
                </form>
            </div>

        </div>
    </div>
</x-layout>
