<style>
.home-background {
    /* background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), */
        /* url('/public/assets/img/possivel-banner.webp') center center / cover no-repeat fixed; */
    position: relative;
    min-height: 70%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-overlay {
    text-align: center;
    color: <?php echo FONT_SECONDARY; ?>;
    padding: 2rem;
    backdrop-filter: blur(2px) brightness(0.85);
    border-radius: 1rem;
    box-shadow: 0 0 40px rgba(0, 0, 0, 0.5);
}

.home-form .form-control {
    font-size: 1.25rem;
    padding: 1rem 1.25rem;
    border-radius: 0.5rem 0 0 0.5rem;
    border-right: none;
}

.home-form .btn {
    font-size: 1.25rem;
    padding: 1rem 2rem;
    border-radius: 0 0.5rem 0.5rem 0;
}

.home-form .input-group {
    max-width: 700px;
    margin: 0 auto;
    overflow: hidden;
}

</style>

<!-- Banner Logic -->
<script>
$(function() {
  const banners = [
    '/public/assets/img/possivel-banner.webp',
    '/public/assets/img/banner_3.webp',
    '/public/assets/img/banner_2.webp'
  ];

  const $banners = $('.hero-banner');
  let current = 0;
  const fadeDuration = 1000; // duração do fade em ms
  const displayDuration = 5000; // tempo entre as trocas

  // Inicializa as imagens nas divs
  $banners.each(function(index) {
    $(this).css('background-image', `url('${banners[index]}')`);
  });

  // Esconde todas e mostra a primeira
  $banners.hide().eq(current).show();

  function trocaBanner() {
    const next = (current + 1) % banners.length;
    $banners.eq(current).fadeOut(fadeDuration);
    $banners.eq(next).fadeIn(fadeDuration);
    current = next;
  }

  setInterval(trocaBanner, displayDuration);
});

</script>

<div class="home-background">
  <div class="hero-banner" id="hero-banner-1"></div>
  <div class="hero-banner" id="hero-banner-2"></div>
  <div class="hero-banner" id="hero-banner-3"></div>
  <div class="hero-overlay container" data-aos="fade-up" data-aos-duration="1200">
    <h1 class="mb-1 display-5 fw-bold drop-shadow" style="font-size: 2rem" data-aos="fade-up" data-aos-delay="100">
      Encontre o imóvel dos seus sonhos!
    </h1>

    <p class="mb-4 display-5 drop-shadow" style="font-size: .95rem;" data-aos="fade-up" data-aos-delay="200">
      Pesquise agora e descubra casas, apartamentos e terrenos disponíveis perto de você.
    </p>

    <form action="/results" method="get" class="home-form" data-aos="fade-up" data-aos-delay="300">
      <div class="input-group shadow-lg">
        <input type="text" name="query" class="form-control" placeholder="Digite o tipo de imóvel ou localização..." aria-label="Pesquisar imóvel">
        <button class="btn btn-primary" type="submit">Buscar</button>
      </div>
    </form>
  </div>
</div>
