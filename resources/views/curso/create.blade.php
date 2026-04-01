<x-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 border-secondary-subtle">
                <h2 class="my-0"><span class="font-weight-bold">Cadastrar</span> - Curso</h2>
            </div>

            <form action="{{ route('curso.store') }}" method="post" class="col-12">
                @csrf
                @include('curso._form', ['botao' => 'Cadastrar'])
            </form>
        </div>
    </div>
</x-layout>