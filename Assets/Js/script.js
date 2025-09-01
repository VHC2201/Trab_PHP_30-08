$(document).ready(function () {
    $(document).on('click', '.add-idioma', function () {
        $('#idiomasFields').append(
            '<div class="input-group mb-2">' +
                '<input type="text" name="idioma[]" class="form-control" placeholder="Idioma" required>' +
                '<select name="nivel_idioma[]" class="form-select ms-2" required>' +
                    '<option value="">Selecione o nível</option>' +
                    '<option value="Básico">Básico</option>' +
                    '<option value="Intermediário">Intermediário</option>' +
                    '<option value="Avançado">Avançado</option>' +
                    '<option value="Fluente">Fluente</option>' +
                '</select>' +
                '<button type="button" class="btn btn-outline-danger remove-field ms-2">-</button>' +
            '</div>'
        );
    });

    $(document).on('click', '.add-experience', function () {
        $('#experienceFields').append(
            '<div class="mb-2 border p-2 rounded">' +
                '<div class="input-group mb-2">' +
                    '<input type="text" name="empresa[]" class="form-control" placeholder="Nome da empresa" required>' +
                '</div>' +
                '<div class="input-group mb-2">' +
                    '<input type="text" name="atividade[]" class="form-control" placeholder="Funções/Atividades realizadas" required>' +
                    '<button type="button" class="btn btn-outline-danger remove-field ms-2">-</button>' +
                '</div>' +
            '</div>'
        );
    });

    $(document).on('click', '.add-reference', function () {
        $('#referenceFields').append(
            '<div class="mb-2 border p-2 rounded">' +
                '<div class="input-group mb-2">' +
                    '<input type="text" name="nome_referencia[]" class="form-control" placeholder="Nome da referência" required>' +
                '</div>' +
                '<div class="input-group mb-2">' +
                    '<input type="text" name="telefone_referencia[]" class="form-control" placeholder="Telefone da referência" required>' +
                    '<button type="button" class="btn btn-outline-danger remove-field ms-2">-</button>' +
                '</div>' +
            '</div>'
        );
    });

    $(document).on('click', '.remove-field', function () {
        $(this).closest('.input-group').parent().remove();
    });

    $('#dob').on('change', function () {
        var dob = $(this).val();
        var age = 0;
        if (dob) {
            var dobDate = new Date(dob);
            var today = new Date();
            age = today.getFullYear() - dobDate.getFullYear();
            var m = today.getMonth() - dobDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < dobDate.getDate())) {
                age--;
            }
            if (age < 0) age = 0;
        }
        $('#age').val(age);
    });
});