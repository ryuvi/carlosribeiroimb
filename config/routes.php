<?php
return array(
    '/' => array('BaseController', 'index'),
    '/results' => array('BaseController', 'results'),
    '/404' => array('BaseController', 'notFound'),
    '/test' => array('BaseController', 'test'),

    '/ads/:slug' => array('AdController', 'show'),

    '/quem-somos' => array('BaseController', 'quemSomos'),

    // Admin
    '/admin' => array('AdminController', 'index'),
    '/admin/import' => array('AdminController', 'import'),
    '/admin/login' => array('AdminController', 'login'),
    '/admin/logout' => array('AdminController', 'logout'),

    '/admin/categories' => array('CategoryController', 'index'),
    '/admin/categories/create' => array('CategoryController', 'create'),
    '/admin/categories/edit/:slug' => array('CategoryController', 'edit'),
    '/admin/categories/delete/:slug' => array('CategoryController', 'delete'),

    '/admin/ads' => array('AdController', 'index'),
    '/admin/ads/create' => array('AdController', 'create'),
    '/admin/ads/store' => array('AdController', 'store'),
    '/admin/ads/show/:slug' => array('AdController', 'show'),
    '/admin/ads/edit/:slug' => array('AdController', 'edit'),
    '/admin/ads/update/:slug' => array('AdController', 'update'),
    '/admin/ads/delete/:slug' => array('AdController', 'delete'),

    '/admin/attributes' => array('AttributeController', 'index'),
    '/admin/attributes/create' => array('AttributeController', 'create'),
    '/admin/attributes/edit/:slug' => array('AttributeController', 'edit'),
    '/admin/attributes/delete/:slug' => array('AttributeController', 'delete'),

    '/admin/users' => array('UserController', 'index'),
    '/admin/users/create' => array('UserController', 'create'),
    '/admin/users/store' => array('UserController', 'store'),
    '/admin/users/edit/:slug' => array('UserController', 'edit'),
    '/admin/users/update/:slug' => array('UserController', 'update'),
    '/admin/users/delete/:slug' => array('UserController', 'delete'),
);
