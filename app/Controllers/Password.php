<?php

namespace App\Controllers;

class Password extends BaseController
{
    public function index()
    {
        echo password_hash('admin123', PASSWORD_DEFAULT);
    }
}