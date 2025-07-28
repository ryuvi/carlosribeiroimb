<div class="container-fluid bg-white py-5">
    <div class="container">
        <div class="row">
            <!-- Coluna principal: Card do anúncio -->
            <div class="col-lg-8 col-md-12 mb-4">
                <div class="card shadow-lg rounded-lg">
                    <div class="card-header">
                    <div id="carousel" class="carousel slide">
                        <!-- Indicadores (bolinhas) -->
                        <div class="carousel-indicators">
                            <?php foreach ($adImg as $key => $img): ?>
                                <button type="button"
                                        data-bs-target="#carousel"
                                        data-bs-slide-to="<?php echo $key; ?>"
                                        class="<?php echo $key === $index ? 'active' : ''; ?>"
                                        <?php if ($key === $index): ?>aria-current="true"<?php endif; ?>
                                        aria-label="Slide <?php echo $key + 1; ?>"></button>
                            <?php endforeach; ?>
                        </div>

                        <div class="carousel-inner" style="height: 500px; max-height: 500px;">
                            <?php foreach ($adImg as $key => $img): ?>
                                <div class="carousel-item justify-content-center <?php echo $key === $index ? 'active' : ''; ?>">
                                    <div style="height:500px;display: flex; align-items:center; justify-content: center">
                                        <img src="<?php echo htmlspecialchars($img->file_path); ?>"
                                            class="d-block"
                                            alt="<?php echo htmlspecialchars($ad->title) . ' imagem ' . ($key + 1); ?>"
                                            style="object-fit: contain !important;max-width:100%;max-height:100%;">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Controles de navegação -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Próxima</span>
                        </button>
                    </div>
                        <?php if (count($adImg) > 1): ?>
                            <!-- Miniaturas abaixo do carrossel -->
                            <div class="d-flex flex-wrap justify-content-center">
                                <?php foreach ($adImg as $key => $img): ?>
                                    <div class="m-1" style="width: 80px; cursor:pointer;">
                                        <img src="<?php echo htmlspecialchars($img->file_path); ?>"
                                            alt="Miniatura <?php echo $key + 1; ?>"
                                            class="img-thumbnail"
                                            onclick="document.querySelector('#carousel .carousel-indicators [data-bs-slide-to=\'<?php echo $key; ?>\']').click();">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">

                        <h3 class="fs-2 font-weight-bold"><?php echo htmlspecialchars($ad->title); ?></h3>
                        <p><span class="fw-bold">Preço:</span> R$ <?php echo number_format($ad->getAdValue(), 2, ',', '.'); ?> </p>

                        <hr>

                        <div class="row mb-3">
                            <?php foreach($ad->getAdAttributes() as $attribute): ?>
                                <?php if ($attribute->getAttributeName() == "Destaque" || $attribute->getAttributeName() == "Preço"): continue; endif; ?>
                                <div class="col-12 col-lg-6">
                                    <p class="mb-0">
                                        <span class="fw-bold text-muted"><?php echo $attribute->getAttributeName(); ?>:</span>
                                        <span class="text-muted">
                                            <?php echo ($attribute->getAttributeName() == "Preço") ? 'R$ '.number_format($attribute->value, 2, ',', '.') : $attribute->value; ?>
                                        </span>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="text-muted mt-3"><?php echo $ad->description; ?></div>
                    </div>
                </div>
            </div>

            <!-- Coluna lateral: Outros anúncios (limitados a 5) -->
            <div class="col-lg-4 col-md-12">
                <!-- Botão de contato -->
                <div class="bg-white p-3 rounded shadow mb-4">
                    <a href="https://wa.me/5512991627565" class="btn btn-success w-100">
                        <i class="bi bi-whatsapp"></i>
                        Entrar em contato!
                    </a>
                </div>

                <h5 class="mb-3 fw-bold">Outros anúncios</h5>

                <?php
                $temOutros = false;
                foreach (Ad::first(6) as $otherAd) {
                    if ($otherAd->id == $ad->id) continue;

                    $temOutros = true;
                    $otherAdImgs = $otherAd->getAdMidia();
                    $thumb = isset($otherAdImgs[0]) ? $otherAdImgs[0]->file_path : 'placeholder.jpg';
                    ?>
                    <a class="d-flex align-items-start mb-3 bg-white p-2 rounded shadow text-decoration-none text-primary" href="/ads/<?php echo urlencode($otherAd->slug); ?>" data-hover-shadow="true">
                        <div class="flex-shrink-0 me-2">
                            <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?php echo htmlspecialchars($otherAd->title); ?>" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 text-decoration-none text-primary"><?php echo htmlspecialchars($otherAd->title); ?></h6>
                            <p class="text-decoration-none text-muted">R$ <?php echo number_format($otherAd->getAdValue(), 2, ',', '.'); ?></p>
                        </div>
                    </a>
                    <?php
                }
                if (!$temOutros) {
                    echo "<p>Nenhum outro anúncio disponível.</p>";
                }
                ?>
            </div>


        </div>
    </div>
</div>
