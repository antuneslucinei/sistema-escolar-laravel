$(document).ready(function () {

    $(document).on('click', '#btn-add-conteudo', function (e) {
        e.preventDefault();

        let cloneConteudo = $('.conteudo-modelo')
            .clone()
            .removeClass('conteudo-modelo d-none')
            .addClass('conteudo-item');

        $('.campos-novos').append(cloneConteudo);

        $('.campos-novos').find('[name="titulo[]"]').prop('required', true);
        $('.campos-novos').find('[name="descricao[]"]').prop('required', true);


    });

    $(document).on('click', '.btn-remove-conteudo', function (e) {
        e.preventDefault();

        if (!confirm("Deseja remover este conteudo?")) return;

        let container = $(this).closest('.conteudo-item');

        let id = container.find('[name="id[]"]').val();

        // Se já existe no banco → apenas marca como excluído
        if (id && id.length > 0) {
            container.css({ 'background-color': '#eb9e9e' });
            container.find('[name="foi_excluido[]"]').val(1);

            $(this)
                .addClass('d-none')
                .siblings('.btn-desfazer-remocao')
                .removeClass('d-none');

        }
        // Se é novo → remove da tela
        else {
            container.remove();
        }
    });

    $(document).on('click', '.btn-desfazer-remocao', function (e) {
        e.preventDefault();

        if (!confirm("Deseja desfazer a remoção do conteudo?")) return;

        let container = $(this).closest('.conteudo-item');

        let id = container.find('[name="id[]"]').val();

        // volta visual normal
        container.css({ 'background-color': '#ffff' });


        // marca como NÃO excluído
        container.find('[name="foi_excluido[]"]').val(0);

        $(this)
            .addClass('d-none')
            .siblings('.btn-remove-conteudo')
            .removeClass('d-none');
    });

});
