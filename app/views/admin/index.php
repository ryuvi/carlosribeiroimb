<div class="d-flex h-100">
<?php include_once('app/components/sidebar.php'); ?>
<div class="container-fluid py-4 overflow-y-scroll">
    <h1 class="mb-4">Painel Administrativo</h1>

    <?php if (false/* isset($_SESSION['user']) && $_SESSION['user']->role == 'admin' */): ?>
    <div class="row">
        <!-- Cards com estatísticas -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <h5 class="card-title" style="color: <?php echo FONT_PRIMARY; ?>">Usuários</h5>
                    <p class="card-text display-6" id="count-users">--</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <h5 class="card-title" style="color: <?php echo FONT_PRIMARY; ?>">Anúncios Ativos</h5>
                    <p class="card-text display-6" id="count-ads-active">--</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <h5 class="card-title" style="color: <?php echo FONT_PRIMARY; ?>">Pendentes</h5>
                    <p class="card-text display-6" id="count-ads-pending">--</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body">
                    <h5 class="card-title" style="color: <?php echo FONT_PRIMARY; ?>">Rejeitados</h5>
                    <p class="card-text display-6" id="count-ads-rejected">--</p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (ENV == 'dev'): ?>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="color: <?php echo FONT_SECONDARY; ?>">Importar Dados de Demonstração</h5>
                <i class="bi bi-upload"></i> <!-- Ícone opcional (usa Bootstrap Icons) -->
            </div>
            <div class="card-body">
                <form action="/admin/import" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="xml" class="form-label fw-bold" style="color: <?php echo FONT_PRIMARY; ?>">Arquivo XML</label>
                        <input type="file" name="xml" id="xml" class="form-control" accept=".xml" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="color: <?php echo FONT_SECONDARY; ?>">
                        <i class="bi bi-cloud-arrow-up me-1"></i> Importar
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Gráfico -->
    <div class="row mt-5">
    <div class="col-md-12">
        <h4 class="mb-4">📢 Últimos Anúncios</h4>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach(array_slice(Ad::all(), 0, 6) as $ad): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-1"><?php echo $ad->title; ?></h5>
                            <p class="card-text text-muted mb-2">
                                <small><i class="bi bi-calendar3"></i> Publicado em: <?php echo date('d/m/Y', strtotime($ad->created_at)); ?></small>
                            </p>
                            <p class="card-text text-truncate">
                                <?php echo substr($ad->description, 0, 100); ?>...
                            </p>
                        </div>
                        <div class="card-footer text-end">
                            <a href="/ads/<?php echo $ad->slug; ?>" class="btn btn-sm btn-primary">Ver anúncio</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</div>

</div>