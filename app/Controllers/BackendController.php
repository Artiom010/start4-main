<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Session\Session;
use CodeIgniter\Validation\ValidationInterface;
use Config\App;
use Psr\Log\LoggerInterface;

class BackendController extends Controller
{

    /**
     * @var array
     */
    protected $helpers = ['array', 'mine'];

    protected string $main_layout;
    protected array $data;
    protected string $path;
    protected Session $session;
    protected IncomingRequest $segment;
    protected BaseConnection $db;
    protected ValidationInterface $validation;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        $this->segment = \Config\Services::request();
        $this->validation = \Config\Services::validation();

        $this->main_layout = 'backend/layout';

        $this->data['class'] = strtolower(uri(2));
        $this->path = '/' . ADM_CONTROLLER . '/' . $this->data['class'] . '/';

        $this->data['path'] = $this->path;
        $this->data['add_path'] = $this->path . 'put/';
        $this->data['edit_path'] = $this->path . 'item/';
        $this->data['order_path'] = $this->path . 'order/';
        $this->data['delete_path'] = $this->path . 'delete/';

        $this->_is_logged_in();
    }

    private function _is_logged_in(): void
    {
        $id = session()->get('admin_id');
        $login = session()->get('admin_login');
        $isLoggedIn = session()->get('isLoggedIn');

        if (empty($id) || empty($login) || empty($isLoggedIn)) {
            if (uri(2) != 'login') {
                header("Location:"."/".ADM_CONTROLLER."/login");
                exit();
            }
        }
    }
}
