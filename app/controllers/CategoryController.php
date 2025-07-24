<?php

class CategoryController extends BaseController
{
    public function index()
    {
        $categories = Category::all();
        $this->render('admin/categories/index', compact('categories'));
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];

            $cover = null;
            if (!empty($_FILES['category_image']['name'])) {
                $uploadDir = 'public/assets/img/categories/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $filename = uniqid() . '_' . basename($_FILES['category_image']['name']);
                $targetPath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['category_image']['tmp_name'], $targetPath)) {
                    $cover = $filename;
                }
            }

            $category = new Category();
            $category->name = $name;
            $category->slug = $this->slugify($name);
            $category->parent_id = null;
            $category->cover = '/' . $cover;

            $category->save();

            $this->redirect('/admin/categories');
        } else {
            $categories = Category::all();
            $this->render('admin/categories/form', compact('categories'));
        }
    }

    public function edit($slug)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $category = Category::findBySlug($slug);

            if (!$category) {
                $this->redirect('/404');
            }

            $category->name = $_POST['name'];
            $category->slug = $_POST['slug'];
            $category->parent_id = isset($_POST['parent_id']) ? $_POST['parent_id'] : null;

            if (!empty($_FILES['category_image']['name'])) {
                $uploadDir = 'public/uploads/';
                $filename = uniqid() . '_' . basename($_FILES['category_image']['name']);
                $targetPath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['category_image']['tmp_name'], $targetPath)) {
                    $category->cover = '/' . $filename;
                }
            }

            $category->save();
            $this->redirect('/admin/categories');
        } else {
            $category = Category::findBySlug($slug);

            if (!$category) {
                $this->redirect('/404');
            }

            $categories = Category::all();
            $this->render('admin/categories/form', compact('category', 'categories'));
        }
    }

    public function delete($slug)
    {
        $category = Category::findBySlug($slug);

        if ($category) {
            $category->delete();
        }

        $this->redirect('/admin/categories');
    }
}
