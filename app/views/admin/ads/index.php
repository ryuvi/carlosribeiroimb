<div class="d-flex h-100 bg-light">
    <?php include_once('app/components/sidebar.php'); ?>

    <div class="container py-5 overflow-y-scroll">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">📢 Anúncios</h2>
            <a href="/admin/ads/create" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-lg"></i> Novo Anúncio
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Título</th>
                                <th>Categoria</th>
                                <th>Status</th>
                                <th>Criado em</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($ads)): ?>
                                <?php foreach ($ads as $ad): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($ad->title); ?></td>
                                        <td><?php echo htmlspecialchars($ad->getAdCategory()->name); ?></td>
                                        <td>
                                            <?php if ($ad->status): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($ad->created_at)); ?></td>
                                        <td class="text-end">
                                            <a href="/ads/<?php echo $ad->slug; ?>" class="btn btn-sm btn-outline-info me-1" title="Ver">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="/admin/ads/edit/<?php echo $ad->slug; ?>" class="btn btn-sm btn-outline-warning me-1" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="/admin/ads/delete/<?php echo $ad->slug; ?>" class="btn btn-sm btn-outline-danger" title="Excluir"
                                               onclick="return confirm('Deseja excluir este anúncio?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-megaphone-off fs-3 mb-2 d-block"></i>
                                        Nenhum anúncio encontrado.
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
