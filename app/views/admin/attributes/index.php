<div class="d-flex h-100 bg-light">
    <?php include_once('app/components/sidebar.php'); ?>

    <div class="container py-5 overflow-y-scroll">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">🔧 Atributos</h2>
            <a href="/admin/attributes/create" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg"></i> Novo Atributo
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nome</th>
                                <th>Tipo de Entrada</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($attributes)): ?>
                                <?php foreach ($attributes as $attribute): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($attribute->name); ?></td>
                                        <td>
                                            <?php
                                                $types = array(
                                                    'text' => 'Texto',
                                                    'select' => 'Lista',
                                                    'number' => 'Número',
                                                    'date' => 'Data'
                                                );
                                                echo isset($types[$attribute->input_type]) ? $types[$attribute->input_type] : $attribute->input_type;
                                            ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="/admin/attributes/edit/<?php echo $attribute->id; ?>" class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="/admin/attributes/delete/<?php echo $attribute->id; ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                                               onclick="return confirm('Deseja excluir este atributo?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-sliders2 fs-3 mb-2 d-block"></i>
                                        Nenhum atributo encontrado.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
