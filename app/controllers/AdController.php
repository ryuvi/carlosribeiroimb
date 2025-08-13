<?php

use Dom\Attr;

class AdController extends BaseController
{
    // GET Methods
    public function index()
    {
        $ads = Ad::all();
        $this->render('admin/ads/index', compact('ads'));
    }

    public function create()
    {
        $categories = Category::all();
        $attributes = Attribute::all();
        $this->render('admin/ads/form', compact('categories', 'attributes'));
    }

    public function show($slug)
    {
        $ad = Ad::findBySlug($slug);
        if (!$ad) {
            $this->notFound();
        }
        $index = 0;
        $adImg = $ad->getAdMidia();
        $this->render('ads/index', compact('ad', 'adImg', 'index'));
    }

    public function edit($slug)
    {
        $ad = Ad::findBySlug($slug);
        if (!$ad) {
            $this->notFound();
        }

        $categories = Category::all();

        // Carrega mídias
        $adMedia = AdMidia::all();

        $attValues = AdAttributeValue::where('ad_id', $ad->id)->get();
        $byAttId = array();
        foreach($attValues as $value) {
            $byAttId[$value->attribute_id] = $value;
        }
        $attributes = Attribute::all();

        $this->render('admin/ads/form', compact('ad', 'categories', 'adMedia', 'attributes', 'byAttId'));
    }

    // POST Methods
    public function store()
    {
        $ad = new Ad();
        $ad->user_id = $_SESSION['user']->id; // Assumindo que há autenticação
        $ad->category_id = $_POST['category_id'];
        $ad->title = $_POST['title'];
        $ad->slug = $this->slugify($_POST['title']);
        $ad->description = $_POST['description'];
        $ad->status = 1;
        $ad->created_at = date('Y-m-d H:i:s');
        $ad->updated_at = date('Y-m-d H:i:s');

        if ($ad->save()) {
            $ad = Ad::findBySlug($ad->slug);
            $adId = $ad->id;
            $this->handleMediaUpload($adId);
            $this->handleAttributes($adId);
            header('Location: /admin/ads/');
            exit;
        } else {
            $error = "Erro ao salvar anúncio.";
            $categories = Category::all();
            $this->render('admin/ads/form', compact('error', 'categories'));
        }
    }

    private function handleAttributes($adId)
    {
        $attributes = Attribute::all();
        foreach ($attributes as $attribute) {
            $key = 'attribute_' . $attribute->id;
            if (!isset($_POST[$key])) continue; // Pula se não foi enviado

            $value = $_POST[$key];

            // Tratamento de checkbox
            if ($attribute->input_type === 'checkbox') {
                $value = $value === 'on' ? 1 : 0;
            }

            $attr = AdAttributeValue::where('ad_id', $adId)->get();
            if (empty($attr)) {
                $adAttribute = new AdAttributeValue();
                $adAttribute->ad_id = $adId;
                $adAttribute->attribute_id = $attribute->id;
                $adAttribute->value = $value;
                $adAttribute->save();
            }
            else {
                foreach ($attr as $attrValue) {
                    if ($attrValue->attribute_id === $attribute->id) {
                        $attrValue->value = $value;
                        $attrValue->save();
                    }
                }
            }

        }
    }

    public function update($slug)
    {
        $ad = Ad::findBySlug($slug);
        if (!$ad) {
            $this->notFound();
        }

        $ad->category_id = $_POST['category_id'];
        $ad->title = $_POST['title'];
        $ad->slug = $this->slugify($_POST['title']);
        $ad->description = $_POST['description'];
        $ad->status = $_POST['status'];
        $ad->updated_at = date('Y-m-d H:i:s');

        if ($ad->save()) {
            $this->handleMediaDelete();
            $this->handleMediaUpload($ad->id);
            $this->handleAttributes($ad->id);
            header('Location: /admin/ads/');
            exit;
        } else {
            $error = "Erro ao atualizar anúncio.";
            $categories = Category::all();

            $adMedia = AdMidia::all();

            $this->render('admin/ads/form', compact('error', 'ad', 'categories', 'adMedia'));
        }
    }

    public function delete($slug)
    {
        $ad = Ad::findBySlug($slug);
        if ($ad) {
            // Remove mídias
            $mediaFiles = AdMidia::where('ad_id', $ad->id)->get();

            foreach ($mediaFiles as $media) {
                $file = __DIR__ . '/../../' . ltrim($media->file_path, '/');
                if (file_exists($file)) {
                    unlink($file);
                }
                $media->delete();
            }

            $ad->delete();
        }

        header('Location: /admin/ads');
        exit;
    }

    private function handleMediaUpload($adId)
    {
        echo json_encode($_FILES['media_files']['name']);
        if (!empty($_FILES['media_files']['name'])) {
            foreach ($_FILES['media_files']['name'] as $i => $name) {
                $tmpName = $_FILES['media_files']['tmp_name'][$i];
                if (!is_uploaded_file($tmpName)) continue;

                $type = mime_content_type($tmpName);
                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $ext;
                $uploadDir = 'public/uploads/ads/';
                $uploadPath = $uploadDir . $filename;

                if (!file_exists($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                if (move_uploaded_file($tmpName, $uploadPath)) {
                    $fileType = (strpos($type, 'video') !== false) ? 'video' : 'image';

                    $adMedia = new AdMidia();
                    $adMedia->ad_id = $adId;
                    $adMedia->file_path = '/' . $uploadPath;
                    $adMedia->file_type = $fileType;
                    $adMedia->save();
                }
            }
        }
    }

    private function handleMediaDelete()
    {
        if (!empty($_POST['delete_media']) && is_array($_POST['delete_media'])) {
            foreach ($_POST['delete_media'] as $mediaId) {
                $media = AdMidia::find($mediaId);
                if (!empty($media)) {
                    $path = __DIR__ . '/../../' . ltrim($media->file_path, '/');
                    if (file_exists($path)) {
                        unlink($path);
                    }
                    $media->delete();
                }
            }
        }
    }

}
