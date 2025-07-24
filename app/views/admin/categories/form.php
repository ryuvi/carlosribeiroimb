<div class="d-flex h-100">
<?php include_once('app/components/sidebar.php'); ?>

<div class="container-fluid bg-light pt-4">
    <h2 class="container mb-4"><?php echo isset($category) ? 'Editar Categoria' : 'Criar Categoria'; ?></h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form class="container bg-white shadow rounded p-4" action="<?php echo isset($category) ? '/admin/categories/update/' . $category->slug : '/admin/categories/create'; ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="name" class="form-label">Nome da Categoria</label>
            <input type="text" class="form-control" id="name" name="name" required value="<?php echo isset($category) ? htmlspecialchars($category->name) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Imagem da Categoria (opcional)</label>
            <div id="drop-zone" class="border border-2 border-secondary rounded p-4 text-center" style="cursor: pointer; border-style: dashed !important;">
                <p class="mb-1">Arraste e solte uma imagem aqui ou clique para selecionar</p>
                <input type="file" id="category_image" name="category_image" accept="image/*" style="display:none;">

                <div id="preview-container" style="position: relative; display: <?php echo isset($category) && $category->cover ? 'block' : 'none'; ?>; margin-top: 10px;">
                    <img id="preview" src="<?php echo isset($category->cover) ? $category->cover : '#'; ?>" alt="Preview da Imagem" style="max-width: 100%; max-height: 200px; border-radius: 5px;" />
                    <button type="button" id="remove-image" style="
                        position: absolute;
                        top: 5px;
                        right: 5px;
                        background: rgba(0,0,0,0.5);
                        color: white;
                        border: none;
                        border-radius: 50%;
                        width: 24px;
                        height: 24px;
                        cursor: pointer;
                        font-weight: bold;
                        line-height: 18px;
                        padding: 0;
                    ">×</button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/admin/categories" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>
</div>

<script>
$(document).ready(function() {
    var dropZone = $('#drop-zone');
    var fileInput = $('#category_image');
    var previewContainer = $('#preview-container');
    var preview = $('#preview');
    var removeBtn = $('#remove-image');

    dropZone.on('click', function() {
        fileInput.trigger('click');
    });

    dropZone.on('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        dropZone.addClass('bg-light');
    });

    dropZone.on('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        dropZone.removeClass('bg-light');
    });

    dropZone.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        dropZone.removeClass('bg-light');
        var files = e.originalEvent.dataTransfer.files;
        if (files.length > 0) {
            fileInput[0].files = files;
            showPreview(files[0]);
        }
    });

    fileInput.on('change', function() {
        if (this.files && this.files[0]) {
            showPreview(this.files[0]);
        }
    });

    removeBtn.on('click', function(e) {
        e.stopPropagation();
        fileInput.val('');
        preview.attr('src', '#');
        previewContainer.hide();
    });

    function showPreview(file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.attr('src', e.target.result);
            previewContainer.show();
        }
        reader.readAsDataURL(file);
    }
});
</script>
