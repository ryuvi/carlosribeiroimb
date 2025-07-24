<div class="container-fluid border-bottom shadow" style="background-color: <?php echo SECONDARY_COLOR; ?>">
<header class="container px-0">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a href="/" class="navbar-brand d-flex align-items-center">
                <div class="me-2">
                    <img src="<?php echo SITE_LOGO; ?>" alt="Logo <?php echo SITE_NAME; ?>" width="48">
                </div>
                <?php $name = explode('-', SITE_NAME); ?>
                <div class="d-flex flex-column fst-italic">
                    <span class="fw-semibold text-dark" style="font-size: 1.25rem;"><?php echo $name[0]; ?></span>
                    <span class="fw-regular text-dark" style="font-size: .90rem;"><?php echo $name[1]; ?></span>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item text-end">
                        <a href="https://wa.me/5512991627565" class="nav-link fw-bold fs-6" aria-current="page">Anúncie aqui!</a>
                    </li>
                    <li class="nav-item text-end">
                        <a href="/quem-somos" class="nav-link fw-bold fs-6">Sobre Nós</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
</div>