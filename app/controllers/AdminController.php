<?php

class AdminController extends BaseController {
    public function index() {
        if (isset($_SESSION['user'])) {
            $this->render('admin/index');
        } else {
            $this->redirect('/admin/login');
        }
    }

    public function logout() {
        unset($_SESSION['user']);
        $this->redirect('/admin/login');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = User::where('username', $_POST['usuario'])->get();
            $user = $user[0];
            if ($user->password === md5($_POST['senha'])) {
                $_SESSION['user'] = $user;
                $this->redirect('/admin');
            } else {
                $this->render('admin/login', array('error' => 'Email ou senha incorretos'));
            }
        } else {
            $this->render('admin/login');
        }
    }

    private function importUsers($users = array()) {
        foreach($users as $user) {
            $newUser = new User();
            $newUser->name = $user->name;
            $newUser->email = $user->email;
            $newUser->password = $user->password;
            $newUser->profile_picture = (isset($user->profile_picture) && trim((string)$user->profile_picture) !== '') ? $user->profile_picture : null;
            $newUser->telefone = (isset($user->telefone) && trim((string)$user->telefone) !== '') ? $user->telefone : null;
            $newUser->slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $user->name)) . '-' . uniqid();;
            $newUser->status = $user->status;
            $newUser->role = $user->role;
            $newUser->created_at = $user->created_at;
            $newUser->updated_at = $user->updated_at;
            $newUser->save();
        }
    }


    private function importCategories($categories = array()) {
        foreach ($categories as $category) {
            $newCategory = new Category();
            $newCategory->parent_id = (isset($category->parent_id) && trim((string)$category->parent_id) !== '') ? (int)$category->parent_id : null;
            $newCategory->name = $category->name;
            $newCategory->slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $category->name)) . '-' . uniqid();;;
            $newCategory->cover = (isset($category->cover) && trim((string)$category->cover) !== '') ? (string)$category->cover : null;
            $newCategory->save();
        }
    }


    private function importAttributes($attributes = array()) {
        foreach($attributes as $attribute) {
            $newAttribute = new Attribute();
            $newAttribute->name = $attribute->name;
            $newAttribute->input_type = $attribute->input_type;
            $newAttribute->category_id = (isset($attribute->category_id) && trim((string)$attribute->category_id) !== '') ? (int)$attribute->category_id : null;
            $newAttribute->save();
        }
    }


    private function importAds($ads = array()) {
        foreach($ads as $ad) {
            $newAd = new Ad();
            $newAd->user_id = (int)$ad->user_id;
            $newAd->category_id = (isset($ad->category_id) && trim((string)$ad->category_id) !== '') ? (int)$ad->category_id : null;
            $newAd->title = $ad->title;
            $newAd->description = $ad->description;
            $newAd->status = $ad->status;
            $newAd->slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $ad->title)) . '-' . uniqid();;;
            $newAd->created_at = $ad->created_at;
            $newAd->updated_at = $ad->updated_at;
            $newAd->save();
        }
    }


    private function importAdMidias($adMidias = array()) {
        foreach($adMidias as $adMidia) {
            $newAdMidia = new AdMidia();
            $newAdMidia->ad_id = (isset($adMidia->ad_id) && trim((string)$adMidia->ad_id) !== '') ? (int)$adMidia->ad_id : null;
            $newAdMidia->file_path = $adMidia->file_path;
            $newAdMidia->file_type = $adMidia->file_type;
            $newAdMidia->created_at = $adMidia->created_at;
            $newAdMidia->save();
        }
    }


    private function importAdAttributeValues($attributes = array()) {
        foreach($attributes as $attribute) {
            $newAdAttributeValue = new AdAttributeValue();
            $newAdAttributeValue->ad_id = (int)$attribute->ad_id;
            $newAdAttributeValue->attribute_id = (int)$attribute->attribute_id;
            $newAdAttributeValue->value = $attribute->value;
            $newAdAttributeValue->save();
        }
    }



    public function import() {
        if (!isset($_FILES['xml']) || $_FILES['xml']['error'] !== 0) {
            echo 'Erro ao enviar o arquivo.';
            return;
        }

        $xmlFilePath = $_FILES['xml']['tmp_name'];
        $xmlContent = file_get_contents($xmlFilePath);

        if (!$xmlContent) {
            echo 'Não foi possível ler o arquivo XML.';
            return;
        }

        $xml = simplexml_load_string($xmlContent);
        if (!$xml) {
            echo 'XML inválido.';
            return;
        }

        // Verifica se a tag raiz é <demo>
        if (!isset($xml->users) && isset($xml->demo)) {
            $xml = $xml->demo;
        }

        if (isset($xml->users)) {
            $this->importUsers($xml->users->user);
        }

        if (isset($xml->categories)) {
            $this->importCategories($xml->categories->category);
        }

        // if (isset($xml->attributes)) {
        //     $this->importAttributes($xml->attributes->attribute);
        // }

        if (isset($xml->ads)) {
            $this->importAds($xml->ads->ad);
        }

        if (isset($xml->attributes)) {
            $this->importAdAttributeValues($xml->attributes->attribute);
        }

        if (isset($xml->ad_midia)) {
            $this->importAdMidias($xml->ad_midia->midia);
        }

        // echo 'Importação concluída com sucesso.';
        $this->redirect('/admin');
    }
}