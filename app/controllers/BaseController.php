<?php

class BaseController {
    public function index()
    {
        $this->render('index');
    }

    public function test()
    {
        echo phpinfo();
        exit;
    }

    public function quemSomos()
    {
        $this->render('quem_somos');
    }

    public function notFound()
    {
        $this->redirect('/404');
    }

    public function results()
    {
        $results = array();

        if (!empty($_GET)) {
            if (isset($_GET['query']) && $_GET['query'] != '') {
                $byAdTitle = Ad::like('title', $_GET['query'])->get();
                $byAdDescription = Ad::like('description', $_GET['query'])->get();
                $byAdAttrVal = AdAttributeValue::like('value', $_GET['query'])->get();
                $byAdAttr = array();
                foreach($byAdAttrVal as $attr) {
                    $byAdAttr[] = Ad::find($attr->ad_id);
                }
                $results = array_merge($byAdTitle, $byAdDescription, $byAdAttr);
            } else {
                $results = array();

                if (isset($_GET['search'])) {
                    $byTitle = Ad::like('title', $_GET['search'])->get();
                    $byDescription = Ad::like('description', $_GET['search'])->get();
                }

                $results = array_merge($byTitle, $byDescription);

                foreach($_GET as $key => $value) {
                    if ($key != 'search' || $key != 'preco_min' || $key != 'preco_max') {
                        $byAttr = AdAttributeValue::like('value', $value)->get();
                        foreach($byAttr as $attr) {
                            $results[] = Ad::find($attr->ad_id);
                        }
                    }
                }

                if (isset($_GET['preco_min']) && isset($_GET['preco_max']) && $_GET['preco_max'] > 0) {
                    $prices = AdAttributeValue::greaterThen('value', $_GET['preco_min'])->lessThen('value', $_GET['preco_max'])->get();
                    $results = array_merge($results, $prices);
                }
            }
        } else {
            $results = Ad::all();
        }
        $this->render('result', compact('results'));
    }

    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }

    protected function createMeta() {
        return array(
            array('name' => 'description', 'content' => SITE_NAME . ' - A vitrine online que conecta vendedores e compradores de carros.'),
            array('name' => 'keywords', 'content' => 'carros, venda de carros, comprar carro, vitrine de carros, ' . SITE_NAME),
            array('name' => 'author', 'content' => SITE_NAME),
            array('property' => 'og:title', 'content' => SITE_NAME . ' - Vitrine de Carros Online'),
            array('property' => 'og:description', 'content' => 'Conectamos vendedores e compradores para facilitar a negociação de veículos.'),
            array('property' => 'og:type', 'content' => 'website'),
            array('property' => 'og:url', 'content' => BASE_URL),
            array('property' => 'og:image', 'content' => OG_IMAGE),
            array('name' => 'twitter:card', 'content' => 'summary_large_image'),
            array('name' => 'twitter:title', 'content' => SITE_NAME . ' - Vitrine de Carros Online'),
            array('name' => 'twitter:description', 'content' => 'Encontre e venda carros com segurança e facilidade na ' . SITE_NAME),
            array('name' => 'twitter:image', 'content' => OG_IMAGE),
            array('http-equiv' => 'X-UA-Compatible', 'content' => 'IE=edge'),
            array('name' => 'viewport', 'content' => 'width=device-width, initial-scale=1'),
        );
    }


    protected function render($page, $data = array()) {
        extract($data);
        $metaTags = $this->createMeta();
        include_once('app/components/head.php');
        if (strpos($page, 'admin') === false) {
            include_once('app/components/header.php');
        }
        include_once('app/views/' . $page . '.php');
        include_once('app/components/footer.php');
    }

    protected function slugify($text)
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        return strtolower($text . '-' . uniqid());
    }
}