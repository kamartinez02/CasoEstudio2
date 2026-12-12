$(document).ready(function () {
    $('#IdCasa').on('change', function () {
        const precioRaw = $(this).find(':selected').data('precio');

        if (precioRaw !== undefined && precioRaw !== '') {
            const precioFormateado = parseFloat(precioRaw).toLocaleString('es-CR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            $('#PrecioCasa').val('₡' + precioFormateado);
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $('#PrecioCasa').val('');
        }
    });

    $('#UsuarioAlquiler').on('input', function () {
        const valor = $(this).val().trim();
        if (valor.length >= 3) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid');
        }
    });

    $('#formAlquilarCasa').on('submit', function (e) {
        let esValido = true;

        const idCasa = $('#IdCasa').val();
        const usuario = $('#UsuarioAlquiler').val().trim();

        if (!idCasa) {
            $('#IdCasa').addClass('is-invalid');
            esValido = false;
        } else {
            $('#IdCasa').removeClass('is-invalid').addClass('is-valid');
        }

        if (usuario.length < 3) {
            $('#UsuarioAlquiler').addClass('is-invalid');
            esValido = false;
        } else {
            $('#UsuarioAlquiler').removeClass('is-invalid').addClass('is-valid');
        }

        if (!esValido) {
            e.preventDefault();
            e.stopPropagation();
        }
    });
});