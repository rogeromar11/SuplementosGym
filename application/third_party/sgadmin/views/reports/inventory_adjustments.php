<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="sg-page-header">
    <div>
        <h1>Reporte de averías</h1>
        <p>Reducciones de existencias por averías, vencimiento u otros motivos</p>
    </div>
    <?php if (has_permission('reportes.exportar')): ?>
        <div class="d-flex gap-2">
            <a href="<?php echo base_url('reports/export_inventory_adjustments_pdf?' . http_build_query($filters)); ?>" class="btn btn-outline-dark"><i class="bi bi-file-earmark-pdf me-1"></i>PDF</a>
            <a href="<?php echo base_url('reports/export_inventory_adjustments_excel?' . http_build_query($filters)); ?>" class="btn btn-outline-success"><i class="bi bi-file-earmark-excel me-1"></i>Excel</a>
        </div>
    <?php endif; ?>
</div>

<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'general') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports'); ?>">General</a></li>
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'orders') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports/orders'); ?>">Pedidos</a></li>
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'products') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports/products'); ?>">Productos</a></li>
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'inventory_adjustments') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports/inventory_adjustments'); ?>">Averías</a></li>
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'deposits') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports/deposits'); ?>">Depósitos</a></li>
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'sellers') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports/sellers'); ?>">Vendedores</a></li>
    <li class="nav-item"><a class="nav-link <?php echo ($activeTab === 'couriers') ? 'active bg-black text-white' : ''; ?>" href="<?php echo base_url('reports/couriers'); ?>">Mensajeros</a></li>
</ul>

<div class="card sg-card mb-3">
    <div class="sg-card-body">
        <form method="get" action="<?php echo base_url('reports/inventory_adjustments'); ?>" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label" for="date_from">Desde</label>
                <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo html_escape($filters['date_from']); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="date_to">Hasta</label>
                <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo html_escape($filters['date_to']); ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label" for="user_id">Usuario</label>
                <select class="form-select" id="user_id" name="user_id">
                    <option value="">Todos</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?php echo (int)$u->id; ?>" <?php echo ((int)$filters['user_id'] === (int)$u->id) ? 'selected' : ''; ?>><?php echo html_escape(trim($u->first_name . ' ' . $u->last_name)); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="reason">Motivo</label>
                <select class="form-select" id="reason" name="reason">
                    <option value="">Todos</option>
                    <?php foreach ($reasons as $reason): ?>
                        <option value="<?php echo html_escape($reason); ?>" <?php echo ($filters['reason'] === $reason) ? 'selected' : ''; ?>><?php echo html_escape($reason); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="search">Buscar</label>
                <input type="text" class="form-control" id="search" name="search" placeholder="Producto, SKU o descripción" value="<?php echo html_escape($filters['search']); ?>">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-brand flex-fill"><i class="bi bi-funnel me-1"></i>Filtrar</button>
                <a href="<?php echo base_url('reports/inventory_adjustments'); ?>" class="btn btn-light" title="Limpiar"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-md-2"><div class="card sg-card"><div class="card-body"><div class="sg-stat-label">Averías</div><div class="sg-stat-value fs-4"><?php echo (int)$totals['adjustments']; ?></div></div></div></div>
    <div class="col-6 col-md-2"><div class="card sg-card" style="border-left-color:#F59E0B;"><div class="card-body"><div class="sg-stat-label">Unidades reducidas</div><div class="sg-stat-value fs-4"><?php echo (int)$totals['units']; ?></div></div></div></div>
    <div class="col-6 col-md-2"><div class="card sg-card" style="border-left-color:#DC2626;"><div class="card-body"><div class="sg-stat-label">Valor ajustado</div><div class="sg-stat-value fs-4 text-danger"><?php echo money($totals['value']); ?></div></div></div></div>
    <div class="col-6 col-md-2"><div class="card sg-card" style="border-left-color:#2563EB;"><div class="card-body"><div class="sg-stat-label">Productos afectados</div><div class="sg-stat-value fs-4"><?php echo (int)$totals['product_count']; ?></div></div></div></div>
    <div class="col-6 col-md-2"><div class="card sg-card" style="border-left-color:#9333EA;"><div class="card-body"><div class="sg-stat-label">Usuarios</div><div class="sg-stat-value fs-4"><?php echo (int)$totals['user_count']; ?></div></div></div></div>
</div>

<div class="card sg-card">
    <div class="sg-card-header"><h5>Detalle de averías</h5></div>
    <div class="sg-card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle data-table data-table-no-search" data-lang-url="<?php echo base_url('assets/vendor/datatables/lang/es-ES.json'); ?>">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th class="text-end">Cantidad</th>
                        <th class="text-end">Stock anterior</th>
                        <th class="text-end">Stock nuevo</th>
                        <th>Motivo</th>
                        <th>Descripción</th>
                        <th class="text-end">Valor</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                        <?php
                        $userName = trim((string)$row->first_name . ' ' . (string)$row->last_name);
                        if ($userName === '') {
                            $userName = 'Sistema';
                        }
                        ?>
                        <tr>
                            <td><?php echo fmt_datetime($row->created_at); ?></td>
                            <td>
                                <div class="fw-semibold"><?php echo html_escape(product_display_name($row)); ?></div>
                                <small class="text-muted-2"><code><?php echo html_escape($row->sku); ?></code></small>
                            </td>
                            <td class="text-end fw-semibold text-danger">-<?php echo (int)$row->quantity; ?></td>
                            <td class="text-end"><?php echo (int)$row->previous_qty; ?></td>
                            <td class="text-end"><?php echo (int)$row->new_qty; ?></td>
                            <td><span class="badge text-bg-warning"><?php echo html_escape($row->reason); ?></span></td>
                            <td><?php echo $row->notes ? nl2br(html_escape($row->notes)) : '<span class="text-muted-2">—</span>'; ?></td>
                            <td class="text-end"><?php echo money($row->total_value); ?></td>
                            <td>
                                <div><?php echo html_escape($userName); ?></div>
                                <?php if (!empty($row->email)): ?><small class="text-muted-2"><?php echo html_escape($row->email); ?></small><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($rows)): ?><p class="text-muted-2 mb-0">No hay averías registradas para los filtros seleccionados.</p><?php endif; ?>
    </div>
</div>
