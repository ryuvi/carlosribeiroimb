<a href="/ads/<?php echo urlencode($ad->slug); ?>"
   class="text-decoration-none text-dark"
   data-aos="fade-up"
   data-aos-delay="<?php echo $index * 100; ?>">

    <div data-hover-shadow="true" class="card shadow-sm mb-4 h-100 me-3 <?php echo $ad->getAdDestaque() ? 'border-2 border-success' : ''; ?>"
         style="max-height: max-content; display: flex; flex-direction: column; width: 24rem">

        <?php $cover = $ad->getAdMidia(); ?>
        <div style="height: 180px">
            <img src="<?php echo htmlspecialchars(!empty($cover) ? $cover[0]->file_path : '/public/assets/img/no_car.jpg'); ?>"
                 class="card-img-top object-fit-cover"
                 alt="<?php echo htmlspecialchars($ad->title); ?>"
                 style="height: 100%; width: 100%; object-fit: cover;">
        </div>

        <div class="card-body d-flex flex-column" style="overflow: hidden;">
            <h6 class="card-title fw-semibold text-truncate mb-2" title="<?php echo htmlspecialchars($ad->title); ?>">
                <?php echo htmlspecialchars($ad->title); ?>
            </h6>

            <?php if ($ad->getAdDestaque()): ?>
                <span class="badge bg-warning text-dark mb-2" style="max-width: fit-content !important; font-size: .60rem">Destaque</span>
            <?php endif; ?>

            <div class="mb-2" style="flex-grow: 1">
                <div class="row gx-2">
                    <?php foreach($ad->getAdAttributes() as $attribute): ?>
                        <?php if ($attribute->getAttributeName() == 'Preço') continue; ?>
                        <div class="col-12 col-lg-6 text-muted small mb-1">
                            <strong><?php echo $attribute->getAttributeName(); ?>:</strong> <?php echo htmlspecialchars($attribute->value); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <hr class="my-2">
            <p class="text-success fw-bold text-end mb-0" style="font-size: 1rem;">
                R$ <?php echo number_format($ad->getAdValue(), 2, ',', '.'); ?>
            </p>
        </div>
    </div>
</a>
