<?php

namespace App\Controllers\Backend;

use App\Controllers\BackendController;
use App\Models\AdminModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;
use Psr\Log\LoggerInterface;

class Auth extends BackendController
{
    protected Model $adminModel;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->adminModel = new AdminModel();
    }

    public function index() {
        return redirect()->to(base_url(ADM_CONTROLLER.'/login'));
    }
    public function login()
    {
        if ($this->request->getMethod() == 'POST') {

            if (!$this->validate(['login'  => 'required', 'password'=>'required'])) {
                return view('backend/pages/auth/index');
            } else {
                $login = htmlspecialchars($this->request->getVar('login', FILTER_UNSAFE_RAW));
                $password = htmlspecialchars($this->request->getVar('password', FILTER_UNSAFE_RAW));
                $user = $this->adminModel->getAdmin($login, md5($password));
                if ($user) {
                    session()->set([
                        'admin_id' => $user['id'],
                        'admin_login' => $user['login'],
                        'isLoggedIn' => TRUE
                    ]);
                    return redirect()->to(base_url(ADM_CONTROLLER.'/menu'));
                } else {
                    session()->setFlashdata('notif_error', lang('App.Password is wrong'));
                    return redirect()->to(base_url(ADM_CONTROLLER.'/login'));
                }
            }
        } else {
            return view('backend/pages/auth/index', $this->data);
        }

    }

    public function logout()
    {
        session()->remove('admin_id');
        session()->remove('admin_login');
        session()->remove('isLoggedIn');

        header("Location:"."/".ADM_CONTROLLER."/login");
        exit();
    }
}
