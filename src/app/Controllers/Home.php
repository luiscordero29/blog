<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $locale = $this->request->getLocale();
        echo $locale;
        return view('welcome_message');
    }
}
