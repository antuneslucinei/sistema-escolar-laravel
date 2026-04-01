<x-layout>
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">
                <h2 class="my-0">
                    <span class="font-weight-bold">Editar</span> - Curso
                </h2>
            </div>

            <div class="col-12">
                <form action="{{ route('curso.update', $modelCurso->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('curso._form', [
                        'botao' => 'Atualizar',
                    ])
                </form>
            </div>

        </div>
    </div>
</x-layout>
