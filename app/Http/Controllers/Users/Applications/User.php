<?php

namespace App\Http\Controllers\Users\Applications;

use App\Utils\Orm;

Abstract Class User extends Orm
{
    public $user = null;
    public $users = [];
    public $userStatus = false;
    public $userMessage = null;
    public $model;

    public function __construct($data = [])
    {
        $this->user = $data;
        $this->model = "App\Models\Users";
    }

    public function initConsult($select = ['*'])
    {
        $this->sql = $this->model::select($select);
    }
}
