<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Blog extends BaseController
{
    public function index()
    {
        $locale = session()->get('locale') ?? 'en';

        $this->request->setLocale($locale);

        $data = array(
            'current_locale' => $this->request->getLocale(),
        );

        return view('blog/index', $data);
    }

    public function lang($lang)
    {
        $supported = ['en', 'es', 'pt-BR'];

        if (!in_array($lang, $supported, true)) {
            $lang = 'en';
        }

        session()->set('locale', $lang);

        return redirect()->route('blog.index');
    }
}
