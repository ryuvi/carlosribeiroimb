


<?php if (strpos($_SERVER['REQUEST_URI'], '/admin') === false) : ?>
<footer class="bg-dark text-light pt-5 pb-3 border-top">
    <div class="container">
        <div class="row">

            <!-- Logo / Nome -->
            <div class="col-md-4 mb-4">
                <h5 class="text-uppercase fw-bold">Carlos Ribeiro <br /> Negócios Imobiliários</h5>
                <p class="small text-light">Conectando pessoas aos melhores imóveis com transparência e confiança.</p>
            </div>

            <!-- Links úteis -->
            <div class="col-md-4 mb-4">
                <h6 class="fw-semibold">Links úteis</h6>
                <ul class="list-unstyled">
                    <li><a href="/" class="text-light text-decoration-none">Início</a></li>
                    <li><a href="/results" class="text-light text-decoration-none">Anúncios</a></li>
                    <!-- <li><a href="/anuncios" class="text-light text-decoration-none">Anúncios</a></li> -->
                    <li><a href="https://wa.me/5512991627565" class="text-light text-decoration-none">Contato</a></li>
                </ul>
            </div>

            <!-- Contato / Redes -->
            <div class="col-md-4 mb-4">
                <h6 class="fw-semibold">Contato</h6>
                <p class="small mb-1"><i class="bi bi-envelope me-2"></i>carlosribeiro.imob@gmail.com</p>
                <p class="small mb-1"><i class="bi bi-telephone me-2"></i>+55 (12) 3922-1050</p>
                <div class="mt-2">
                    <a href="https://www.instagram.com/carlosribeiroimb/" class="text-light me-3"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/5512991627565" class="text-light"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

        </div>

        <hr class="border-secondary" />

        <div class="text-center small text-muted">
            &copy; <?php echo date('Y'); ?> Carlos Ribeiro Imóveis. Todos os direitos reservados.
        </div>
    </div>
</footer>

<?php endif; ?>


<script>
function scrollFeatured(direction) {
    const container = document.getElementById('featured-scroll');
    const scrollAmount = 300; // pixels
    container.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}
</script>
<script>
function scrollAds(direction) {
    const container = document.getElementById('ads-scroll');
    const scrollAmount = 300;
    container.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}
</script>

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
        <script>
            AOS.init();
        </script>
    </body>
</html>