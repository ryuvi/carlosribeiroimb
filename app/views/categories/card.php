<!-- app/views/categories/card.php -->
<a href="/categories/<?php echo urlencode($category->slug); ?>" class="text-decoration-none text-dark" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
    <div class="card shadow-sm mb-4">
        <?php if (!empty($category->cover)): ?>
            <img src="<?php echo htmlspecialchars($category->cover); ?>" class="card-img-top border-bottom-1" alt="<?php echo htmlspecialchars($category->name); ?>">
        <?php else: ?>
            <img src="/public/assets/img/no_car.jpg" class="card-img-top border-bottom" alt="Sem imagem">
        <?php endif; ?>

        <div class="card-body">
            <h5 class="card-title text-bold"><?php echo htmlspecialchars($category->name); ?></h5>
        </div>
    </div>
</a>
