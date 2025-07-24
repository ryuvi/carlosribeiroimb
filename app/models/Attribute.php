<?php

class Attribute extends BaseModel {
    public static $table = 'attributes';

    public $id;
    public $name;
    public $input_type;
    public $options;
    public $filtro;
    public $category_id;

    public function getValuesForCBs()
    {
        $allValues = AdAttributeValue::where('attribute_id', $this->id)->get();
        $values = array();
        foreach ($allValues as $value) {
            $values[] = $value->value;
        }
        return array_unique($values);
    }
}
