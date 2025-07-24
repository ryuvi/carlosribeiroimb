<div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center bg-light">
  <div class="p-5 bg-white rounded-4 shadow-lg" style="width: 100%; max-width: 420px;">
    <div class="text-center mb-4">
      <!-- <i class="bi bi-user-circle fa-3x text-primary mb-2"></i> -->
       <img src="<?php echo SITE_LOGO; ?>" alt="<?php echo SITE_NAME; ?>" style="width: 128px;" class="mb-3">
      <h2 class="fw-bold">Acesso Administrativo</h2>
      <!-- <p class="text-muted mb-0">Entre para gerenciar seus imóveis</p> -->
    </div>
    <form action="/admin/login" method="post">
      <div class="form-floating mb-3">
        <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Usuário" required>
        <label for="usuario"><i class="bi bi-person me-2"></i>Usuário</label>
      </div>
      <div class="form-floating mb-4">
        <input type="password" class="form-control" id="senha" name="senha" placeholder="Senha" required>
        <label for="senha"><i class="bi bi-lock me-2"></i>Senha</label>
      </div>
      <!-- Mensagem de erro opcional -->
      <?php if (isset($error)): ?>
        <div class="alert alert-danger">Usuário ou senha inválidos.</div>
      <?php endif; ?>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
          <i class="fas fa-sign-in-alt me-2"></i>Entrar
        </button>
      </div>
    </form>
  </div>
</div>