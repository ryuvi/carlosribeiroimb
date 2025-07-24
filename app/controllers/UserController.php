<?php

class UserController extends BaseController
{
    public function index()
    {
        if ($_SESSION['user']->role !== 'admin') {
            $users = User::whereIn('role', array('user', 'moderator'))->get();
        } else if ($_SESSION['user']->role === 'admin') {
            $users = User::all();
        }
        $this->render('admin/users/index', compact('users'));
    }

    public function create()
    {
        $this->render('admin/users/form');
    }

    public function store()
    {
        $user = new User();

        $user->name     = isset($_POST['name']) ? $_POST['name'] : '';
        $user->username = isset($_POST['username']) ? $_POST['username'] : '';
        $user->email    = isset($_POST['email']) ? $_POST['email'] : '';
        $user->telefone = isset($_POST['telefone']) ? $_POST['telefone'] : '';
        $user->role     = isset($_POST['role']) ? $_POST['role'] : 'user';
        $user->status   = isset($_POST['status']) ? $_POST['status'] : 0;
        $user->slug     = $this->slugify($user->username);

        if (!empty($_POST['password'])) {
            $user->password = md5($_POST['password']); // ⚠️ Substitua por uma alternativa segura se possível
        }

        if (!empty($_FILES['profile_picture']['name'])) {
            $uploadDir = 'uploads/profile_pictures/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = basename($_FILES['profile_picture']['name']);
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
            $targetFile = $uploadDir . time() . '_' . $filename;

            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile)) {
                $user->profile_picture = '/' . $targetFile;
            } else {
                $error = "Erro ao fazer upload da imagem.";
                $this->render('admin/users/form', compact('error', 'user'));
                return;
            }
        }

        if ($user->save()) {
            $success = "Usuário criado com sucesso.";
            $this->render('admin/users/form', compact('success', 'user'));
        } else {
            $error = "Erro ao criar usuário.";
            $this->render('admin/users/form', compact('error', 'user'));
        }
    }

    public function edit($slug)
    {
        $user = User::findBySlug($slug);
        if (!$user) {
            $this->notFound();
            return;
        }

        $this->render('admin/users/form', compact('user'));
    }

    public function update($slug)
    {
        $user = User::findBySlug($slug);
        if (!$user) {
            $this->notFound();
            return;
        }

        $user->name     = isset($_POST['name']) ? $_POST['name'] : '';
        $user->username = isset($_POST['username']) ? $_POST['username'] : '';
        $user->email    = isset($_POST['email']) ? $_POST['email'] : '';
        $user->telefone = isset($_POST['telefone']) ? $_POST['telefone'] : '';
        $user->role     = isset($_POST['role']) ? $_POST['role'] : 'user';
        $user->status   = isset($_POST['status']) ? $_POST['status'] : 'inactive';

        if (!empty($_POST['password'])) {
            $user->password = md5($_POST['password']); // ⚠️ veja observação acima
        }

        if (!empty($_FILES['profile_picture']['name'])) {
            $uploadDir = 'uploads/profile_pictures/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = basename($_FILES['profile_picture']['name']);
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
            $targetFile = $uploadDir . time() . '_' . $filename;

            if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetFile)) {
                $user->profile_picture = '/' . $targetFile;
            } else {
                $error = "Erro ao fazer upload da imagem.";
                $this->render('admin/users/form', compact('error', 'user'));
                return;
            }
        }

        if ($user->save()) {
            $success = "Usuário atualizado com sucesso.";
            $this->render('admin/users/form', compact('success', 'user'));
        } else {
            $error = "Erro ao atualizar usuário.";
            $this->render('admin/users/form', compact('error', 'user'));
        }
    }

    public function delete($slug)
    {
        $user = User::findBySlug($slug);
        if ($user) {
            $user->delete();
        }

        header('Location: /admin/users');
        exit;
    }
}
