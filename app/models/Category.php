<?php

class Category extends BaseModel {
    public static $table = 'categories';

    public $parent_id;
    public $name;
    public $slug;
    public $cover;
}
