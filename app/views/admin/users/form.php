<div class="d-flex h-100">
<?php include_once('app/components/sidebar.php'); ?>

<div class="container-fluid bg-light py-5 overflow-y-scroll">
    <h2 class="mb-4 fw-bold container">
        <i class="bi bi-person"></i> <?php echo isset($user) ? 'Editar Usuário' : 'Novo Usuário'; ?>
    </h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form class="container bg-white shadow rounded p-3" method="POST" enctype="multipart/form-data" action="<?php echo isset($user) ? '/admin/users/update/' . $user->slug : '/admin/users/store'; ?>">
        <div class="row">
            <div class="mb-3">
                <label for="name" class="form-label">Nome</label>
                <input type="text" name="name" id="name" class="form-control"
                       placeholder="Digite o nome completo"
                       value="<?php echo isset($user->name) ? htmlspecialchars($user->name) : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Usuário</label>
                <input type="text" name="username" id="username" class="form-control"
                       placeholder="Nome de usuário para login"
                       value="<?php echo isset($user->username) ? htmlspecialchars($user->username) : ''; ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email" class="form-control"
                       placeholder="exemplo@email.com"
                       value="<?php echo isset($user->email) ? htmlspecialchars($user->email) : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" name="telefone" id="telefone" class="form-control"
                       placeholder="(00) 00000-0000"
                       value="<?php echo isset($user->telefone) ? htmlspecialchars($user->telefone) : ''; ?>">
            </div>
        </div>

        <div class="row">
            <div class="mb-3">
                <label for="password" class="form-label">
                    Senha <?php echo isset($user) ? '(deixe em branco para manter)' : ''; ?>
                </label>
                <div class="input-group">
                    <input type="password" name="password" id="password" class="form-control"
                        placeholder="Defina uma nova senha">
                    <button class="btn btn-outline-danger" type="button" onclick="togglePasswordVisibility()"><i class="bi bi-eye-slash" id="passVisible"></i></button>
                    <button class="btn btn-outline-secondary" type="button" onclick="generatePassword()">Gerar/Resetar</button>
                </div>
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Papel</label>
                <select name="role" id="role" class="form-select">
                    <?php if (isset($_SESSION['user']) && $_SESSION['user']->role == 'admin'): ?>
                        <option class="w-100" value="admin" <?php echo (isset($user->role) && $user->role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <?php endif; ?>
                    <option class="w-100" value="user" <?php echo (isset($user->role) && $user->role == 'user') ? 'selected' : ''; ?>>Usuário</option>
                    <option class="w-100" value="moderator" <?php echo (isset($user->role) && $user->role == 'moderator') ? 'selected' : ''; ?>>Moderador</option>
                </select>
            </div>
        </div>

        <script>
        function togglePasswordVisibility() {
            $('#password').attr('type', $('#password').attr('type') === 'password' ? 'text' : 'password');
            if ($('#passVisible').hasClass('bi-eye-slash')) {
                $('#passVisible').removeClass('bi-eye-slash');
                $('#passVisible').addClass('bi-eye');
            }
            else {
                $('#passVisible').removeClass('bi-eye');
                $('#passVisible').addClass('bi-eye-slash');
            }

        }
        function generatePassword(length = 12) {
            const chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_+";
            let password = "";
            for (let i = 0; i < length; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('password').value = password;
        }
        </script>

        <div class="mb-3">
            <label for="profile_picture" class="form-label">Foto de Perfil</label>
            <input type="file" name="profile_picture" id="profile_picture" class="form-control" placeholder="Escolha uma imagem">
            <?php if (!empty($user->profile_picture)): ?>
                <div class="mt-2">
                    <img src="<?php echo htmlspecialchars($user->profile_picture); ?>" alt="Foto de Perfil" style="max-height: 100px;" class="rounded shadow-sm">
                </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="1" <?php echo (isset($user->status) && $user->status == 1) ? 'selected' : ''; ?>>Ativo</option>
                <option value="0" <?php echo (isset($user->status) && $user->status == 0) ? 'selected' : ''; ?>>Inativo</option>
            </select>
        </div>

        <div class="d-flex justify-content-end">
            <a href="/admin/users" class="btn btn-secondary me-2">Cancelar</a>
            <button type="submit" class="btn btn-success">Salvar</button>
        </div>
    </form>
</div>
</div>
