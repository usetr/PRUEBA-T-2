<?php $pageTitle = 'Create Document'; ?>

<h2>Create New Document</h2>

<form action="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=store" method="POST">
    <div class="form-group">
        <label for="doc_nombre">Document Name:*</label>
        <input type="text" id="doc_nombre" name="doc_nombre" required value="<?php echo htmlspecialchars($_POST['doc_nombre'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="doc_id_tipo">Document Type:*</label>
        <select id="doc_id_tipo" name="doc_id_tipo" required onchange="previewCodigo()">
            <option value="">-- Seleccionar --</option>
            <?php foreach ($tipos as $tipo): ?>
                <option value="<?php echo $tipo['tip_id']; ?>" <?php echo (isset($_POST['doc_id_tipo']) && $_POST['doc_id_tipo'] == $tipo['tip_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($tipo['tip_nombre'] . ' (' . $tipo['tip_prefijo'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label for="doc_id_proceso">Proceso:*</label>
        <select id="doc_id_proceso" name="doc_id_proceso" required onchange="previewCodigo()">
            <option value="">-- Seleccionar --</option>
            <?php foreach ($procesos as $proceso): ?>
                <option value="<?php echo $proceso['pro_id']; ?>" <?php echo (isset($_POST['doc_id_proceso']) && $_POST['doc_id_proceso'] == $proceso['pro_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($proceso['pro_nombre'] . ' (' . $proceso['pro_prefijo'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-group">
        <label>Código (Vista Previa):</label>
        <div class="code-preview" id="codigo-preview">
            <?php echo $codigoPreview ? htmlspecialchars($codigoPreview) : 'Seleccione tipo y proceso para ver el código'; ?>
        </div>
    </div>
    
    <div class="form-group">
        <label for="doc_contenido">Content:</label>
        <textarea id="doc_contenido" name="doc_contenido"><?php echo htmlspecialchars($_POST['doc_contenido'] ?? ''); ?></textarea>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-success">Create Document</button>
        <a href="<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=index" class="btn">Cancel</a>
    </div>
</form>

<script>
function previewCodigo() {
    var idTipo = document.getElementById('doc_id_tipo').value;
    var idProceso = document.getElementById('doc_id_proceso').value;
    var previewDiv = document.getElementById('codigo-preview');
    
    if (idTipo && idProceso) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '<?php echo Config::getBaseUrl(); ?>/index.php?controller=documento&action=previewCodigo', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    previewDiv.textContent = response.codigo;
                } else {
                    previewDiv.textContent = 'Error generating code';
                }
            }
        };
        xhr.send('doc_id_tipo=' + idTipo + '&doc_id_proceso=' + idProceso);
    } else {
        previewDiv.textContent = 'Seleccione tipo y proceso para ver el código';
    }
}
</script>
