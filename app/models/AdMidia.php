<?php

class AdMidia extends BaseModel
{
    public static $table = 'ad_media';

    public $ad_id;
    public $file_path;
    public $file_type;
    public $created_at;
}