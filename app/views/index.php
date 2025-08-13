<!-- Hero Banner -->
<?php include_once('app/components/hero.php'); ?>

<!-- Categories Section -->
<div class="container-fluid py-5">
    <div class="container position-relative">
        <h2 class="text-start mb-4">Anúncios em Destaque</h2>
        <?php include('app/components/divider.php'); ?>

        <!-- Botões de navegação -->
        <button class="scroll-btn left" onclick="scrollFeatured(-1)">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="scroll-btn right" onclick="scrollFeatured(1)">
            <i class="bi bi-chevron-right"></i>
        </button>

        <!-- Carrossel de anúncios -->
        <div id="featured-scroll" class="scroll-container">
            <?php foreach (Ad::where('status', 1)->limit(10)->get() as $index => $ad): ?>
                <?php if(!$ad->getAdDestaque()): continue; endif; ?>
                <div class="me-3 flex-shrink-0" >
                    <?php include('app/views/ads/card.php'); ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-end mt-4">
            <a href="/results" class="btn ver-mais px-4">Ver Mais <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>


<!-- Ads Section -->
<div class="container-fluid py-5 bg-light">
    <div class="container position-relative">
        <h2 class="text-start mb-4">Anúncios</h2>
        <?php include('app/components/divider.php'); ?>

        <!-- Botões de navegação -->
        <button class="scroll-btn left" onclick="scrollAds(-1)">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="scroll-btn right" onclick="scrollAds(1)">
            <i class="bi bi-chevron-right"></i>
        </button>

        <!-- Carrossel horizontal -->
        <div id="ads-scroll" class="scroll-container">
            <?php foreach (Ad::where('status', 1)->limit(10)->get() as $index => $ad): ?>
                <?php if ($ad->getAdDestaque()): continue; endif; ?>
                <div class="me-3 flex-shrink-0">
                    <?php include('app/views/ads/card.php'); ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-end mt-4">
            <a href="/results" class="btn ver-mais px-4">Ver Mais <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

