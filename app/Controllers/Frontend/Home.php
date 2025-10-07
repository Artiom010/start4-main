<?php

namespace App\Controllers\Frontend;

use App\Controllers\FrontendController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends FrontendController
{
    public function index(): string
    {
        
        $page = $this->menuModel->where("id", 1)->first();
        
        if(!$page) throw PageNotFoundException::forPageNotFound();
        
        $this->data['page'] = $page;
        $this->_init_seo($page);

        return view('frontend/pages/home/index', $this->data);
    }

    public function text(): string
    {
        $page = $this->menuModel->where("uri", uri(1))->where("isShown", 1)->first();
        if(!$page) throw PageNotFoundException::forPageNotFound();

        $this->data['page'] = $page;
        $this->_init_seo($page);

        return view('frontend/pages/home/text', $this->data);
    }
}
