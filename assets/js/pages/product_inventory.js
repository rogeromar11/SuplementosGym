$(document).ready(function () {
    var form = document.getElementById('inventoryAdjustForm');
    var modalEl = document.getElementById('inventoryAdjustModal');
    if (!form || !modalEl) return;

    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    var $form = $(form);
    var $qty = $('#adjustQuantity');
    var $current = $('#adjustCurrentStock');
    var $new = $('#adjustNewStock');

    function currentStock() {
        return parseInt($current.text(), 10) || 0;
    }

    function updateNewStock() {
        var stock = currentStock();
        var qty = parseInt($qty.val(), 10);
        if (!qty || qty < 0) qty = 0;
        if (qty > stock) {
            qty = stock;
            $qty.val(stock);
        }
        $new.text(Math.max(0, stock - qty));
    }

    $qty.on('input change', updateNewStock);

    $(modalEl).on('shown.bs.modal', function () {
        $qty.attr('max', currentStock()).val(1);
        $('#adjustReason').val('');
        $('#adjustNotes').val('');
        updateNewStock();
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        var stock = currentStock();
        var qty = parseInt($qty.val(), 10);
        if (!qty || qty < 1) {
            sgms.toast('error', 'Atención', 'Indique una cantidad mayor a cero.');
            return;
        }
        if (qty > stock) {
            sgms.toast('error', 'Atención', 'La cantidad no puede superar el inventario actual.');
            return;
        }
        if (!$('#adjustReason').val()) {
            sgms.toast('error', 'Atención', 'Seleccione el motivo del ajuste.');
            return;
        }
        if ($.trim($('#adjustNotes').val()) === '') {
            sgms.toast('error', 'Atención', 'Indique la descripción del motivo.');
            return;
        }

        sgms.loading('Ajustando inventario...');
        $.ajax({
            url: $form.data('url'),
            type: 'POST',
            data: {
                quantity: qty,
                reason: $('#adjustReason').val(),
                notes: $('#adjustNotes').val()
            },
            dataType: 'json'
        }).done(function (res) {
            sgms.stopLoading();
            if (!res.success) {
                sgms.toast('error', 'Error', res.message);
                return;
            }
            var newStock = parseInt(res.data.new_qty, 10) || 0;
            $('#stock_qty').val(newStock);
            $current.text(newStock);
            $qty.attr('max', newStock);
            if (newStock <= 0) {
                $('#btnAdjustInventory').hide();
            }
            updateNewStock();
            modal.hide();
            sgms.toast('success', 'Correcto', res.message);
        }).fail(function (xhr) {
            sgms.stopLoading();
            sgms.toast('error', 'Error', xhr.responseJSON ? xhr.responseJSON.message : 'No fue posible ajustar el inventario.');
        });
    });
});
