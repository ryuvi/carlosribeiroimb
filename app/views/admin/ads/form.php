<div class="d-flex h-100">
<?php include_once('app/components/sidebar.php'); ?>

<div class="container-fluid py-4 overflow-y-scroll bg-light">
    <h2 class="mb-4 container"><?php echo isset($ad) ? 'Editar Anúncio' : 'Criar Anúncio'; ?></h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form class="container p-3 bg-white rounded shadow" action="<?php echo isset($ad) ? '/admin/ads/update/' . $ad->slug : '/admin/ads/store'; ?>" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Título</label>
            <input type="text" class="form-control" id="title" name="title" required value="<?php echo isset($ad) ? htmlspecialchars($ad->title) : ''; ?>">
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Categoria</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat->id; ?>" <?php echo (isset($ad) && $ad->category_id == $cat->id) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Descrição</label>
            <textarea class="form-control" id="description" name="description" rows="5" required><?php echo isset($ad) ? htmlspecialchars($ad->description) : ''; ?></textarea>
        </div>

        <script>
            $(document).ready(function() {
                $('#description').summernote({
                    height: 200,
                });
            });
        </script>

        <!-- Upload de mídias com acúmulo de arquivos -->
        <div class="mb-3">
            <label for="media_files" class="form-label">Imagens/Vídeos</label>
            <input type="file" class="form-control" name="media_files[]" id="media_files" multiple accept="image/*,video/*">
            <small class="text-muted">Você pode enviar várias imagens ou vídeos. Clique mais de uma vez para adicionar mais.</small>
        </div>

        <div id="file-preview" class="d-flex flex-wrap gap-2 mb-3"></div>

        <!-- Mídias existentes -->
        <?php if (isset($adMedia) && count($adMedia) > 0): ?>
            <div class="mb-3">
                <label class="form-label">Mídias Existentes</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($adMedia as $media): ?>
                        <div style="position: relative; display: inline-block; margin: 8px; text-align: center;">
                            <?php if ($media->file_type === 'image'): ?>
                                <img src="<?php echo htmlspecialchars($media->file_path); ?>" alt="Imagem" style="width: 100px; border-radius: 4px;">
                            <?php elseif ($media->file_type === 'video'): ?>
                                <video width="150" controls style="border-radius: 4px;">
                                    <source src="<?php echo htmlspecialchars($media->file_path); ?>" type="video/mp4">
                                    Seu navegador não suporta vídeos.
                                </video>
                            <?php endif; ?>
                            <div style="margin-top: 4px;">
                                <label style="font-size: 0.85em;">
                                    <input type="checkbox" name="delete_media[]" value="<?php echo $media->id; ?>">
                                    Remover
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Atributos adicionais -->

        <?php foreach($attributes as $attribute): ?>
            <?php if ($attribute->name == 'Categoria') continue; ?>
            <?php if ($attribute->input_type == 'checkbox'): ?>
                <div class="mb-3 form-check">
                    <input <?php echo isset($byAttId[$attribute->id]) ? 'checked' : ''; ?>  type="checkbox" name="attribute_<?php echo $attribute->id; ?>" class="form-check-input" id="attribute_<?php echo $attribute->id; ?>">
                    <label class="form-check-label" for="attribute_<?php echo $attribute->id; ?>"><?php echo $attribute->name; ?></label>
                </div>
            <?php elseif ($attribute->input_type == 'select'): ?>
                <div class="mb-3">
                    <label for="attribute_<?php echo $attribute->id; ?>" class="form-label"><?php echo $attribute->name; ?></label>
                    <select class="form-select" id="attribute_<?php echo $attribute->id; ?>" name="attribute_<?php echo $attribute->id; ?>">
                        <?php foreach (explode(',', $attribute->options) as $option): ?>
                            <option <?php echo isset($byAttId[$attribute->id]) && $byAttId[$attribute->id]->value == $option ? 'selected' : ''; ?> value="<?php echo $option; ?>"><?php echo $option; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <label for="attribute_<?php echo $attribute->id; ?>" class="form-label"><?php echo $attribute->name; ?></label>
                    <input value="<?php echo isset($byAttId[$attribute->id]) ? $byAttId[$attribute->id]->value : ''; ?>" type="<?php echo $attribute->input_type; ?>" class="form-control" id="attribute_<?php echo $attribute->id; ?>" name="attribute_<?php echo $attribute->id; ?>">
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/admin/ads" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>
</div>

<!-- Script para acumulador de arquivos e envio -->
<script>
    const form = document.querySelector('form');
    const input = document.getElementById('media_files');
    const preview = document.getElementById('file-preview');

    let filesArray = [];

    input.addEventListener('change', (event) => {
        const newFiles = Array.from(event.target.files);
        filesArray = filesArray.concat(newFiles);
        input.value = ''; // limpar para permitir nova seleção

        renderPreview();
    });

    function renderPreview() {
        preview.innerHTML = '';
        filesArray.forEach(file => {
            const type = file.type;
            if (type.startsWith('image')) {
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.style.width = '100px';
                img.style.borderRadius = '4px';
                img.style.marginRight = '8px';
                preview.appendChild(img);
            } else if (type.startsWith('video')) {
                const video = document.createElement('video');
                video.src = URL.createObjectURL(file);
                video.controls = true;
                video.style.width = '150px';
                video.style.borderRadius = '4px';
                video.style.marginRight = '8px';
                preview.appendChild(video);
            }
        });
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const formData = new FormData(form);

        filesArray.forEach(file => {
            formData.append('media_files[]', file);
        });

        console.log(formData);

        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) throw new Error('Erro ao salvar!')
            return response.text();
        })
        .then(() => {
            alert('Salvo com sucesso!')
            window.location.href = '/admin/ads';
        })
        .catch(error => alert('Erro ao salvar: ' + error.message))
    });
</script>
