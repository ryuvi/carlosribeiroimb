<?php

class AttributeController extends BaseController
{
    public function index()
    {
        $attributes = Attribute::all();
        $categories = Category::all();
        $this->render('admin/attributes/index', compact('attributes', 'categories'));
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $attribute = new Attribute();
            $attribute->name = $_POST['name'];
            $attribute->input_type = $_POST['input_type'];
            $attribute->options = $_POST['values'];
            $attribute->category_id = $_POST['category_id'];

            if ($attribute->save()) {
                $success = "Atributo \"$attribute->name\" criado com sucesso.";
                $categories = Category::all();
                $this->render('admin/attributes/form', compact('success', 'categories'));
            } else {
                $error = "Erro ao criar atributo \"$attribute->name\".";
                $categories = Category::all();
                $this->render('admin/attributes/form', compact('error', 'categories'));
            }
        } else {
            $categories = Category::all();
            $this->render('admin/attributes/form', compact('categories'));
        }
    }

    public function edit($slug)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $attribute = Attribute::find($slug);
            if (!$attribute) {
                $this->notFound();
            }

            $attribute->name = $_POST['name'];
            $attribute->input_type = $_POST['input_type'];
            $attribute->options = $_POST['values'];
            $attribute->category_id = $_POST['category_id'];

            if ($attribute->save()) {
                $success = "Atributo \"$attribute->name\" atualizado com sucesso.";
                $categories = Category::all();
                $this->render('admin/attributes/form', compact('success', 'attribute', 'categories'));
            } else {
                $error = "Erro ao atualizar atributo \"$attribute->name\".";
                $categories = Category::all();
                $this->render('admin/attributes/form', compact('error', 'attribute', 'categories'));
            }
        } else {
            $attribute = Attribute::find($slug);
            if (!$attribute) {
                $this->notFound();
            }

            $categories = Category::all();
            $this->render('admin/attributes/form', compact('attribute', 'categories'));
        }
    }

    public function delete($slug)
    {
        $attribute = Attribute::find($slug);
        if ($attribute) {
            $attribute->delete();
        }

        $this->redirect('/admin/attributes');
    }
}
