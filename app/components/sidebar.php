<style>
    .nav-link {
        transition: background-color .3s ease-in-out, color .3s ease-in-out;
    }
    .nav-link:hover {
        background-color: <?php echo SECONDARY_COLOR; ?>;
        color: <?php echo FONT_PRIMARY; ?> !important;
    }
</style>
<aside class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white" style="width: 280px; height: 100vh;">
    <!-- Logo + Nome -->
    <a href="/" class="d-flex align-items-center mb-4 text-white text-decoration-none">
        <img src="<?php echo SITE_LOGO; ?>" alt="Logo" width="40" class="me-2" />
        <span class="fs-5 fw-semibold text-light"><?php echo SITE_NAME; ?></span>
    </a>

    <hr class="border-secondary" />

    <!-- Navegação -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a class="nav-link text-light d-flex align-items-center gap-2 <?php echo strpos($_SERVER['REQUEST_URI'], '/admin') !== false && ($_SERVER['REQUEST_URI'] === '/admin/' || $_SERVER['REQUEST_URI'] === '/admin') ? 'active bg-primary' : ''; ?>" href="/admin">
                <i class="bi bi-gear-fill"></i> Painel
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-light d-flex align-items-center gap-2 <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/ads') !== false ? 'active bg-primary' : ''; ?>" href="/admin/ads">
                <i class="bi bi-newspaper"></i> Anúncios
            </a>
        </li>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']->role !== 'user'): ?>
        <li class="nav-item">
            <a class="nav-link text-light d-flex align-items-center gap-2 <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false ? 'active bg-primary' : ''; ?>" href="/admin/categories">
                <i class="bi bi-folder-fill"></i> Categorias
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-light d-flex align-items-center gap-2 <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/attributes') !== false ? 'active bg-primary' : ''; ?>" href="/admin/attributes">
                <i class="bi bi-sliders"></i> Atributos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-light d-flex align-items-center gap-2 <?php echo strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active bg-primary' : ''; ?>" href="/admin/users">
                <i class="bi bi-person"></i> Usuários
            </a>
        </li>
        <?php endif; ?>
    </ul>

    <hr class="border-secondary mt-auto" />

    <!-- Rodapé da Sidebar -->
    <div class="text-white-50 small d-flex justify-content-between">
        <div>
            <?php if (isset($_SESSION['user']->profile_picture)): ?>
                <img src="<?php echo $_SESSION['user']->profile_picture; ?>" alt="Profile Picture" class="rounded-circle me-1" width="24" />
            <?php else: ?>
                <i class="bi bi-person-circle me-1"></i>
            <?php endif; ?>
            <?php echo $_SESSION['user']->name; ?>
        </div>
        <div>
            <a href="/admin/logout" class="text-white-50 small logout">
                Sair
            </a>
        </div>

    </div>
</aside>
