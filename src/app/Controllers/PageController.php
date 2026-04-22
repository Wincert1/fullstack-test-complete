<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Контроллер для статических страниц.
 */
class PageController extends BaseController
{
    /**
     * Страница "О нас".
     *
     * @return string
     */
    public function about(): string
    {
        $content = view('about');
        
        return view('layouts/default', [
            'title'       => 'О нас',
            'currentPage' => 'about',
            'content'     => $content,
        ]);
    }

    /**
     * Страница "Контакты".
     *
     * @return string
     */
    public function contacts(): string
    {
        $content = view('contacts');
        
        return view('layouts/default', [
            'title'       => 'Контакты',
            'currentPage' => 'contacts',
            'content'     => $content,
        ]);
    }
}
