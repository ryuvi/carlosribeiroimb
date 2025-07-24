<?php

class User extends BaseModel {
    public static $table = 'users';

    public $name;
    public $username;
    public $email;
    public $password;
    public $profile_picture;
    public $slug;
    public $telefone;
    public $status;
    public $role;
    public $created_at;
    public $updated_at;
}
