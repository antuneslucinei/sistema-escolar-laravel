<div class="col-12">

    <div class="row">

        <div class="col-12 col-md-6 col-lg-3">
            
            <div class="form-group">
                <label>Tipo</label>
                <input class="form-control @error('tipo') is-invalid @enderror"
                    type="text"
                    name="tipo"
                    value="{{ old('tipo', optional($modelTipoConteudo)->tipo) }}"
                    @disabled(isset($visualizar))>

                @error('tipo')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="col-12 col-md-4 col-lg-2">
            <div class="form-group">
                <label>Status</label>
                <select class="form-control @error('status') is-invalid @enderror"
                    name="status"
                    @disabled(isset($visualizar))>

                    <option value="">-</option>

                    <option value="1"
                        @selected(old('status', optional($modelTipoConteudo)->status) == 1)>
                        Ativo
                    </option>

                    <option value="0"
                        @selected(old('status', optional($modelTipoConteudo)->status) == 0)>
                        Inativo
                    </option>

                </select>

                @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>
        </div>
    </div>        

    <div class="row mt-2">

        @if(!isset($visualizar))
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                {{ $botao }}
            </button>

            <a href="{{ route('tipo_conteudo.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>
        @else
        <div class="col-auto">
            <a href="{{ route('tipo_conteudo.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </div>
        @endif

    </div>

</div>