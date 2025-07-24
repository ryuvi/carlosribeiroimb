<?php

class Ad extends BaseModel {
    public static $table = 'ads';

    public $user_id;
    public $category_id;
    public $title;
    public $description;
    public $status;
    public $slug;
    public $created_at;
    public $updated_at;

    public function getAdCategory() {
        return Category::find($this->category_id);
    }

    public function getAdAttributes() {
        return AdAttributeValue::where('ad_id', $this->id)->get();
    }

    public function getAdDestaque() {
        $attributes = $this->getAdAttributes();
        $destaque = 0;
        foreach ($attributes as $attribute) {
            if ($attribute->getAttributeName() == 'Destaque') {
                $destaque = $attribute->value;
            }
        }
        return $destaque == 1;
    }

    public function getAdValue() {
        $attributes = $this->getAdAttributes();
        $value = 0;
        foreach ($attributes as $attribute) {
            if ($attribute->getAttributeName() == 'Preço') {
                $value = $attribute->value;
            }
        }
        return $value;
    }

    public function getAdMidia() {
        return AdMidia::where('ad_id', $this->id)->get();
    }
}