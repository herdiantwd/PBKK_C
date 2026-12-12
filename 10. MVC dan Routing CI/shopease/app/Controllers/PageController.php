<?php

namespace App\Controllers;

class PageController extends BaseController
{
    public function about(): string
    {
        return view('pages/about', ['title' => 'Tentang ShopEase', 'nav' => 'about']);
    }
}
