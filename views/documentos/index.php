<?php $pageTitle = 'Document List'; ?>

<h2>Document List</h2>

<div class="search-form">
    <form action="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=index" method="GET">
        <input type="hidden" name="controller" value="documento">
        <input type="hidden" name="action" value="index">
        <label for="search">Search:</label>
        <input type="text" id="search" name="search" placeholder="Search by name, code, type or process..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=index" class="btn">Clear</a>
    </form>
</div>

<a href="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=create" class="btn btn-success">New Document</a>

<?php if (empty($documentos)): ?>
    <p style="margin-top: 20px;">No documents found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Proceso</th>
                <th>Fecha Creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($documentos as $doc): ?>
                <tr>
                    <td><?php echo htmlspecialchars($doc['doc_codigo']); ?></td>
                    <td><?php echo htmlspecialchars($doc['doc_nombre']); ?></td>
                    <td><?php echo htmlspecialchars($doc['tip_nombre'] . ' (' . $doc['tip_prefijo'] . ')'); ?></td>
                    <td><?php echo htmlspecialchars($doc['pro_nombre'] . ' (' . $doc['pro_prefijo'] . ')'); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($doc['doc_fecha_creacion'])); ?></td>
                    <td>
                        <a href="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=edit&id=<?php echo $doc['doc_id']; ?>" class="btn btn-primary btn-small">Edit</a>
                        <a href="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=delete&id=<?php echo $doc['doc_id']; ?>" class="btn btn-danger btn-small" onclick="return confirm('Are you sure you want to delete this document?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
