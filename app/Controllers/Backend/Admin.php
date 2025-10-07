<?php

namespace App\Controllers\Backend;

use App\Controllers\BackendController;
use App\Models\AdminModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;
use Exception;
use Psr\Log\LoggerInterface;

class Admin extends BackendController
{
    protected Model $adminModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->adminModel = new AdminModel();
    }

    public function index(): string
    {

        $data = array_merge($this->data, [
            'title' => lang('App.Admins'),
            'admins' => $this->adminModel->findAll(),
        ]);
        return view('backend/pages/admin/index', $data);
    }

    public function put() {
        try {
            $post = $this->request->getPost();
            $post['status'] = 1;
            $post['password'] = md5($post['password']);

            if (!$this->adminModel->insert($post)) {
                throw new Exception(lang('App.Error writing data to table'));
            }

            session()->setFlashdata('notif_success', lang('App.Deleted successfully'));
        } catch (Exception $e) {
            session()->setFlashdata('notif_error', lang('Exception thrown ') . $e->getMessage());
        }

        return redirect()->to(base_url($this->data['path']));
    }

    public function item($id): string
    {
        if($this->request->is('post')) {
            try {

                $post = $this->request->getPost();
                $post['password'] = md5($post['password']);
                $this->adminModel->update($id, $post);

                session()->setFlashdata('notif_success', lang('App.Update successfully'));
            } catch (Exception $e) {
                session()->setFlashdata('notif_error', lang('Exception thrown ') . $e->getMessage());
            }
        }

        $item = $this->adminModel->asObject()->find($id);
        $data = array_merge($this->data, [
            'item' => $item,
            'parent' => lang('App.Admins'),
            'title' => lang('App.Edit').' '.$item->login,
        ]);

        return view('backend/pages/admin/item', $data);
    }

    public function delete($id = false)
    {
        $item = $this->adminModel->find($id);

        try {
            if (!$this->adminModel->delete($id)) {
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
