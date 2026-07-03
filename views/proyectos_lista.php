<?php require_once "views/header.php"; ?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-project-diagram" style="color:var(--cyan)"></i>
            <?= $proyectoEditar ? 'Modificar Proyecto' : 'Gestión de Proyectos' ?>
        </h2>
        <p>Administra los contratos y proyectos de los clientes.</p>
    </div>
    <a href="index.php?page=reporte" target="_blank" class="btn-pdf">
        <i class="fas fa-file-pdf"></i> Generar PDF
    </a>
</div>

<div class="grid">

    <!-- FORMULARIO -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-<?= $proyectoEditar ? 'edit' : 'plus-circle' ?>"></i>
            <?= $proyectoEditar ? 'Editar Proyecto' : 'Nuevo Proyecto' ?>
        </div>

        <form action="index.php?page=proyectos&action=guardar" method="POST">
            <?php if ($proyectoEditar): ?>
                <input type="hidden" name="id" value="<?= $proyectoEditar['id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Cliente</label>
                <select name="cliente_id" required>
                    <option value="">— Seleccione un cliente —</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"
                            <?= ($proyectoEditar && $proyectoEditar['cliente_id'] == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['razon_social']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Nombre del proyecto</label>
                <input type="text" name="nombre_proyecto" required
                       placeholder="Ej. Desarrollo App Móvil"
                       value="<?= $proyectoEditar ? htmlspecialchars($proyectoEditar['nombre_proyecto']) : '' ?>">
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" rows="3"
                          placeholder="Detalles del proyecto..."><?= $proyectoEditar ? htmlspecialchars($proyectoEditar['descripcion']) : '' ?></textarea>
            </div>

            <div class="form-group">
                <label>Fecha de inicio</label>
                <input type="date" name="fecha_inicio" required
                       value="<?= $proyectoEditar ? $proyectoEditar['fecha_inicio'] : '' ?>">
            </div>

            <div class="form-group">
                <label>Estado</label>
                <select name="estado">
                    <?php
                    $estados = ['Pendiente', 'En Desarrollo', 'Finalizado'];
                    foreach ($estados as $est):
                        $sel = ($proyectoEditar && $proyectoEditar['estado'] === $est) ? 'selected' : '';
                    ?>
                        <option value="<?= $est ?>" <?= $sel ?>><?= $est ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                <?= $proyectoEditar ? 'Actualizar proyecto' : 'Guardar proyecto' ?>
            </button>

            <?php if ($proyectoEditar): ?>
                <a href="index.php?page=proyectos" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancelar edición
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- TABLA -->
    <div class="card">
        <div class="card-title">
            <i class="fas fa-list-alt"></i> Listado de Proyectos
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Proyecto</th>
                        <th>Fecha Inicio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($proyectos)): ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    No hay proyectos registrados aún.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($proyectos as $p): ?>
                            <?php
                            $badgeClass = 'badge-pendiente';
                            if ($p['estado'] === 'En Desarrollo') $badgeClass = 'badge-desarrollo';
                            if ($p['estado'] === 'Finalizado')    $badgeClass = 'badge-finalizado';
                            ?>
                            <tr>
                                <td class="muted"><?= $p['id'] ?></td>
                                <td><strong><?= htmlspecialchars($p['cliente_nombre']) ?></strong></td>
                                <td><?= htmlspecialchars($p['nombre_proyecto']) ?></td>
                                <td class="muted"><?= htmlspecialchars($p['fecha_inicio']) ?></td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= htmlspecialchars($p['estado']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <a href="index.php?page=proyectos&action=editar&id=<?= $p['id'] ?>"
                                           class="btn-edit">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <a href="index.php?page=proyectos&action=eliminar&id=<?= $p['id'] ?>"
                                           onclick="return confirm('¿Eliminar el proyecto «<?= htmlspecialchars(addslashes($p['nombre_proyecto'])) ?>»?')"
                                           class="btn-danger">
                                            <i class="fas fa-trash-alt"></i> Eliminar
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once "views/footer.php"; ?>
