<?php defined('BASEPATH') OR exit('No direct script access allowed');
$totals = array('adjustments' => 0, 'units' => 0, 'value' => 0.0);
foreach ($rows as $row) {
    $totals['adjustments']++;
    $totals['units'] += (int)$row->quantity;
    $totals['value'] += (float)$row->total_value;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8px; color: #111114; }
        h1 { font-size: 16px; margin: 0 0 4px; }
        .header { border-bottom: 3px solid #DC2626; padding-bottom: 8px; margin-bottom: 12px; display: flex; justify-content: space-between; }
        .brand { font-weight: 700; font-size: 13px; }
        .brand em { font-style: normal; color: #DC2626; }
        .meta { color: #52525B; font-size: 8px; }
        .filtros { color: #52525B; font-size: 8px; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.data th, table.data td { border: 1px solid #D4D4D8; padding: 3px 4px; text-align: left; }
        table.data th { background: #111114; color: #FFF; font-size: 7px; }
        table.data td { font-size: 7px; }
        .num { text-align: right; }
        .resumen { margin-top: 12px; font-size: 9px; }
        .resumen strong { color: #DC2626; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="brand">SG<em>Mensajeria</em> · Reporte de averías</div>
            <div class="meta">Periodo: <?php echo fmt_date($filters['date_from']); ?> al <?php echo fmt_date($filters['date_to']); ?></div>
            <?php if (!empty($filterLabels)): ?>
                <div class="filtros"><?php echo html_escape(implode(' · ', $filterLabels)); ?></div>
            <?php endif; ?>
        </div>
        <div class="meta">Generado el <?php echo date('d/m/Y H:i'); ?></div>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>SKU</th>
                <th>Producto</th>
                <th class="num">Cantidad</th>
                <th class="num">Stock anterior</th>
                <th class="num">Stock nuevo</th>
                <th>Motivo</th>
                <th>Descripción</th>
                <th class="num">Valor</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="10">Sin averías registradas para el periodo.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <?php
                $userName = trim((string)$row->first_name . ' ' . (string)$row->last_name);
                if ($userName === '') {
                    $userName = 'Sistema';
                }
                ?>
                <tr>
                    <td><?php echo fmt_datetime($row->created_at); ?></td>
                    <td><?php echo html_escape($row->sku); ?></td>
                    <td><?php echo html_escape(product_display_name($row)); ?></td>
                    <td class="num"><?php echo (int)$row->quantity; ?></td>
                    <td class="num"><?php echo (int)$row->previous_qty; ?></td>
                    <td class="num"><?php echo (int)$row->new_qty; ?></td>
                    <td><?php echo html_escape($row->reason); ?></td>
                    <td><?php echo $row->notes ? nl2br(html_escape($row->notes)) : '—'; ?></td>
                    <td class="num"><?php echo number_format((float)$row->total_value, 2); ?></td>
                    <td><?php echo html_escape($userName); ?><?php echo !empty($row->email) ? ' (' . html_escape($row->email) . ')' : ''; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="resumen">
        Averías: <strong><?php echo (int)$totals['adjustments']; ?></strong> ·
        Unidades reducidas: <strong><?php echo (int)$totals['units']; ?></strong> ·
        Valor: <strong><?php echo number_format($totals['value'], 2); ?></strong>
    </div>

    <div class="meta" style="margin-top:16px;">SGMensajeria · <?php echo html_escape(isset($settings['company_phone']) ? $settings['company_phone'] : ''); ?></div>
</body>
</html>
