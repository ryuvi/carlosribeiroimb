<?php

class AdAttributeValue extends BaseModel {
    public static $table = 'ad_attribute_values';

    public $id;
    public $ad_id;
    public $attribute_id;
    public $value;

    public function getAttributeName() {
        return Attribute::find($this->attribute_id)->name;
    }

    public function getAttributeType() {
        return Attribute::find($this->attribute_id)->input_type;
    }

    public function getAttributeObj() {
        return Attribute::find($this->attribute_id);
    }
}
