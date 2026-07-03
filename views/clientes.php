<?php require_once "views/header.php"; ?>

<div class="page-header">
    <div>
        <h2><i class="fas fa-users" style="color:var(--cyan)"></i> Gestión de Clientes</h2>
        <p>Registra y consulta los clientes del sistema.</p>
    </div>
</div>

<div class="grid">

    <div class="card">
        <div class="card-title">
            <i class="fas fa-user-plus"></i> Agregar Cliente
        </div>

        <?php if (isset($_GET['guardado'])): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> Cliente registrado con éxito.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><i class="fas fa-times-circle"></i> Error: RUC/DNI duplicado o datos inválidos.</div>
        <?php endif; ?>

        <form action="index.php?page=clientes&action=guardar" method="POST">
            <div class="form-group">
                <label>RUC / DNI</label>
                <input type="text" name="ruc_dni" required placeholder="Ej. 20123456789">
            </div>
            <div class="form-group">
                <label>Razón Social / Nombre</label>
                <input type="text" name="razon_social" required placeholder="Empresa o nombre completo">
            </div>
            <div class="form-group">
                <label>Teléfono</label>
                <input type="text" name="telefono" placeholder="Ej. 999 888 777">
            </div>
            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" placeholder="contacto@empresa.com">
            </div>
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Guardar cliente
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">
            <i class="fas fa-list"></i> Listado de Clientes
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>RUC / DNI</th>
                        <th>Razón Social</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    No hay clientes registrados aún.
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $c): ?>
                            <tr>
                                <td class="muted"><?= $c['id'] ?></td>
                                <td><code style="color:var(--cyan);background:rgba(6,182,212,.08);padding:.15rem .45rem;border-radius:4px;font-size:.8rem"><?= htmlspecialchars($c['ruc_dni']) ?></code></td>
                                <td><strong><?= htmlspecialchars($c['razon_social']) ?></strong></td>
                                <td class="muted"><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
                                <td class="muted"><?= htmlspecialchars($c['email'] ?? '—') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once "views/footer.php"; ?>
