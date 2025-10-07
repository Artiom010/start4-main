<?php

namespace App\Controllers\Backend;

use App\Controllers\BackendController;
use App\Models\ConstantsModel;


class Constants extends BackendController
{

    public function index(): string
    {
        $constantsModel = new ConstantsModel();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
           
            foreach(get_languages(true) as $lang){
                
                ${$lang} = $this->request->getPost($lang);
            }
           

            foreach(get_languages(true) as $lang){
                foreach (${$lang} as $id => $val) {
                   
                    $constantsModel->update($id, [$lang => $val]);
                    
                }
            }
        }

        $data = array_merge($this->data, [
            'title' => lang('App.Constants'),
            'objects' => $constantsModel->findAll(),
        ]);
        return view('backend/pages/constants/index', $data);
    }
}
