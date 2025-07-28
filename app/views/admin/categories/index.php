<div class="d-flex h-100 bg-light">
    <?php include_once('app/components/sidebar.php'); ?>

    <div class="container py-5 overflow-y-scroll">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">📂 Dashboard de Categorias</h2>
            <a href="/admin/categories/create" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-lg"></i> Nova Categoria
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger shadow-sm"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success shadow-sm"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 rounded">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 1%; white-space: nowrap;">ID</th>
                                <th scope="col">Imagem</th>
                                <th scope="col">Nome</th>
                                <th scope="col" class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td style="white-space: nowrap"><?php echo htmlspecialchars($cat->id); ?></td>
                                        <td class="text-center" style="width: 80px;">
                                            <?php if (!empty($cat->cover)): ?>
                                                <img src="<?php echo htmlspecialchars($cat->cover); ?>" alt="Cover" class="img-fluid rounded" style="max-height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <span class="text-muted small">Sem imagem</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($cat->name); ?></td>
                                        <td class="text-end">
                                            <a href="/admin/categories/edit/<?php echo $cat->slug; ?>" class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="/admin/categories/delete/<?php echo $cat->slug; ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-folder-x fs-3 mb-2 d-block"></i>
                                        Nenhuma categoria encontrada.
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
