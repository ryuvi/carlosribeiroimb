<div class="d-flex h-100">
<?php include_once('app/components/sidebar.php'); ?>

<div class="container-fluid pt-4 bg-light">
    <h2 class="container mb-4"><?php echo isset($attribute) ? 'Editar Atributo' : 'Criar Atributo'; ?></h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form class="container bg-white p-3 rounded shadow" action="<?php echo isset($attribute) ? '/admin/attributes/edit/' . $attribute->id : '/admin/attributes/create'; ?>" method="POST">
        <div class="mb-3">
            <label for="name" class="form-label">Nome do Atributo</label>
            <input type="text" class="form-control" id="name" name="name" required value="<?php echo isset($attribute) ? htmlspecialchars($attribute->name) : ''; ?>">
        </div>

        <div class="mb-3">
            <label for="input_type" class="form-label">Tipo de Entrada</label>
            <select class="form-select" id="input_type" name="input_type" required>
                <?php
                    $types = array('text' => 'Texto', 'number' => 'Número', 'select' => 'Lista', 'checkbox' => 'Caixa de Seleção');
                    foreach ($types as $key => $type):
                ?>
                    <option value="<?php echo $key; ?>" <?php echo (isset($attribute) && $attribute->input_type == $key) ? 'selected' : ''; ?>>
                        <?php echo ucfirst($type); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>


        <div class="mb-3 d-none" id="values-container">
            <label for="values" class="form-label">Valores (separados por vírgula)</label>
            <input type="text" class="form-control" id="values" name="values"
                value="<?php
                    if (isset($attribute) && in_array($attribute->input_type, array('select', 'checkbox'))) {
                        echo htmlspecialchars($attribute->options);
                    }
                ?>">
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/admin/attributes" class="btn btn-outline-secondary">Cancelar</a>
    </form>
</div>
<script>
    const inputType = document.getElementById('input_type');
    const valuesContainer = document.getElementById('values-container');

    function toggleValuesField() {
        const show = ['select'].includes(inputType.value);
        valuesContainer.classList.toggle('d-none', !show);
    }

    inputType.addEventListener('change', toggleValuesField);
    window.addEventListener('DOMContentLoaded', toggleValuesField);
</script>
</div>

