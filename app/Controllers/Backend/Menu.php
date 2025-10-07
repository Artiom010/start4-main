<?php

namespace App\Controllers\Backend;

use App\Controllers\BackendController;
use App\Models\MenuModel;
use CodeIgniter\Files\File;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;
use Exception;
use Psr\Log\LoggerInterface;

class Menu extends BackendController
{
    protected Model $menuModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->menuModel = new MenuModel();
    }

    public function index(): string
    {

        $data = array_merge($this->data, [
            'table' => $this->menuModel->__get("table"),
            'title' => lang('App.Menu'),
            'objects' => $this->menuModel->all(get_lang_for_backend()),
        ]);
        return view('backend/pages/menu/index', $data);
    }

    public function put(): RedirectResponse
    {
        try {
            $this->db->transBegin();
            $post = $this->request->getPost();
            if(isset($post['text'])) $post['text'] = base64to($post['text']);

            if (!$this->menuModel->protect(false)->insert(['isShown' => 1])) {
                throw new Exception(lang('App.Error writing data to table'));
            }

            $id = $this->db->insertID();

            foreach (get_languages() as $key => $value) {
                $post['trans'][$key]['menu_id'] = $id;
            }

            $translations = transformFormArrayToRows($post['trans'], ['text'], true);
            unset($post['trans']);

            if(!empty($temp = $this->request->getFile('img'))) {
                createPath('uploads/' . $this->data['class']);
                $file = new File($temp);
                if(verify_img_extension($file->guessExtension())) {
                    $name = $file->getRandomName() . '.' . $file->guessExtension();
                    $file->move(FCPATH . 'uploads/' . $this->data['class'], $name, true);
                    $post['img'] = $name;
                }
            }

            if($post) $this->menuModel->protect(false)->update($id, $post);
            $this->menuModel->insertTranslations($translations);

            $this->db->transCommit();

            session()->setFlashdata('notif_success', lang('App.Added successfully'));
        } catch (Exception $e) {
            session()->setFlashdata('notif_error', lang('Exception thrown ') . $e->getMessage());

            $this->db->transRollback();
        }

        return redirect()->to(base_url($this->data['path']));
    }

    public function item($id): string
    {
        $item = $this->menuModel->one($id, get_lang_for_backend());

        if($this->request->is('post')) {
            try {
                $post = $this->request->getPost();
                if(isset($post['text'])) $post['text'] = base64to($post['text']);

                $translations = transformFormArrayToRows($post['trans'], ['text'], !$item['system']);
                unset($post['trans']);

                if(!empty($temp = $this->request->getFile('img'))) {
                    createPath('uploads/' . $this->data['class']);
                    $file = new File($temp);
                    if(verify_img_extension($file->guessExtension())) {
                        $name = $file->getRandomName() . '.' . $file->guessExtension();
                        $file->move(FCPATH . 'uploads/' . $this->data['class'], $name, true);
                        $post['img'] = $name;
                    }
                }

                if($post) $this->menuModel->protect(false)->update($id, $post);
                $this->menuModel->updateTranslations($translations);

                session()->setFlashdata('notif_success', lang('App.Update successfully'));
            } catch (Exception $e) {
                session()->setFlashdata('notif_error', lang('Exception thrown ') . $e->getMessage());
            }
        }

        $item = $this->menuModel->one($id, get_lang_for_backend());

        $data = array_merge($this->data, [
            'table' => $this->menuModel->__get("table"),
            'item' => $item,
            'parent' => lang('App.Menu'),
            'title' => lang('App.Edit').' '.$item['title'],
        ]);

        return view('backend/pages/menu/item', $data);
    }

    public function order(): RedirectResponse
    {
        try {
            $post = $this->request->getPost('so');

            foreach($post as $id=>$order) {
                $this->menuModel->protect(false)->update($id, ['order'=>$order]);
            }

            session()->setFlashdata('notif_success', lang('App.Order successfully'));
        } catch (Exception $e) {
            session()->setFlashdata('notif_error', lang('Exception thrown ') . $e->getMessage());
        }

        return redirect()->to(base_url($this->data['path']));
    }

    public function delete($id = false): RedirectResponse
    {
        $item = $this->menuModel->find($id);

        try {
            if (!$this->menuModel->delete($id)) {
                throw new Exception(lang('App.Error deleting data from table'));
            }

            session()->setFlashdata('notif_success', lang('App.Deleted successfully'));
        } catch (Exception $e) {
            $errors[] = lang('Exception thrown') . $e->getMessage();
            session()->setFlashdata('notif_error', $errors);
        }

        return redirect()->to(base_url($this->data['path']));
    }
}
