<div class="d-flex h-100 bg-light">
    <?php include_once('app/components/sidebar.php'); ?>

    <div class="container py-5 overflow-y-scroll">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">👥 Dashboard de Usuários</h2>
            <a href="/admin/users/create" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-lg"></i> Novo Usuário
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
                                <th scope="col">ID</th>
                                <th scope="col">Avatar</th>
                                <th scope="col">Nome</th>
                                <th scope="col">Email</th>
                                <th scope="col">Usuário</th>
                                <th scope="col">Função</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($user->id); ?></td>
                                        <td class="text-center" style="width: 60px;">
                                            <?php if (!empty($user->profile_picture)): ?>
                                                <img src="<?php echo htmlspecialchars($user->profile_picture); ?>" alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($user->name); ?></td>
                                        <td><a href="mailto:<?php echo htmlspecialchars($user->email); ?>"><?php echo htmlspecialchars($user->email); ?></a></td>
                                        <td><code><?php echo htmlspecialchars($user->username); ?></code></td>
                                        <td>
                                            <span class="badge bg-<?php echo $user->role === 'admin' ? 'primary' : ($user->role === 'moderator' ? 'warning text-dark' : 'secondary'); ?>">
                                                <?php echo ucfirst($user->role); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($user->status): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="/admin/users/edit/<?php echo $user->slug; ?>" class="btn btn-sm btn-outline-primary me-1">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="/admin/users/delete/<?php echo $user->slug; ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-people-x fs-3 mb-2 d-block"></i>
                                        Nenhum usuário encontrado.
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
