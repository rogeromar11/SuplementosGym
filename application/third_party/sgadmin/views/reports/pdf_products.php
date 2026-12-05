<?php defined('BASEPATH') OR exit('No direct script access allowed');
$totals = array('quantity' => 0, 'amount' => 0);
foreach ($rows as $row) {
    $totals['quantity'] += (int)$row->quantity_sold;
    $totals['amount'] += (float)$row->total_sold;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #111114; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .header { border-bottom: 3px solid #DC2626; padding-bottom: 8px; margin-bottom: 12px; display: flex; justify-content: space-between; }
        .brand { font-weight: 700; font-size: 13px; }
        .brand em { font-style: normal; color: #DC2626; }
        .meta { color: #52525B; font-size: 8px; }
        .filtros { color: #52525B; font-size: 8px; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th, table.data td { border: 1px solid #D4D4D8; padding: 4px 5px; text-align: left; }
        table.data th { background: #111114; color: #FFF; font-size: 8px; }
        table.data td { font-size: 8px; }
        .num { text-align: right; }
        .resumen { margin-top: 12px; font-size: 9px; }
        .resumen strong { color: #DC2626; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="brand">SG<em>Mensajeria</em> · Reporte de productos</div>
            <div class="meta">Periodo: <?php echo fmt_date($filters['date_from']); ?> al <?php echo fmt_date($filters['date_to']); ?></div>
            <div class="filtros">Bodega: <?php echo html_escape($warehouseName); ?></div>
        </div>
        <div class="meta">Generado el <?php echo date('d/m/Y H:i'); ?></div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>SKU</th>
                <th>Producto</th>
                <th class="num">Cantidad vendida</th>
                <th class="num">Total vendido</th>
                <th class="num">Existencias actuales</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="6">Sin productos vendidos para el periodo.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo fmt_date($row->sale_date); ?></td>
                    <td><?php echo html_escape($row->sku); ?></td>
                    <td><?php echo html_escape($row->item_name); ?></td>
                    <td class="num"><?php echo (int)$row->quantity_sold; ?></td>
                    <td class="num"><?php echo number_format((float)$row->total_sold, 2); ?></td>
                    <td class="num"><?php echo (int)$row->stock_qty; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="resumen">
        Unidades vendidas: <strong><?php echo (int)$totals['quantity']; ?></strong> ·
        Venta total: <strong><?php echo number_format($totals['amount'], 2); ?></strong>
    </div>

    <div class="meta" style="margin-top:16px;">SGMensajeria · <?php echo html_escape(isset($settings['company_phone']) ? $settings['company_phone'] : ''); ?></div>
</body>
</html>
