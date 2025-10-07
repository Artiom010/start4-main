<?php

namespace App\Controllers;

use App\Models\ConstantsModel;
use App\Models\MenuModel;
use CodeIgniter\Controller;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Model;
use CodeIgniter\Session\Session;
use Psr\Log\LoggerInterface;

class FrontendController extends Controller
{

    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * @var array
     */
    protected $helpers = ['array', 'mine'];
    protected array $data;
    protected Session $session;
    protected IncomingRequest $segment;
    protected BaseConnection $db;
    protected Model $constantsModel;
    protected Model $menuModel;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        $this->segment = \Config\Services::request();

        if (empty(session()->get('lang'))) set_lang();
        $this->constantsModel = new ConstantsModel();

        $this->_define_constants();
        

        $this->data['languages'] = get_languages(true);
        $this->data['lclang'] = get_lang(FALSE);
        $this->data['clang'] = get_lang(TRUE);
        $this->data['site_url'] = (isset($_SERVER['HTTPS']) ? "https" : "http") . '://' . $_SERVER['HTTP_HOST'];
        $this->data['without_get_url'] = $this->data['site_url'] . parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        $this->data['full_url'] = $this->data['site_url'] . $_SERVER['REQUEST_URI'];
        $this->data['breadcrumbs'] = array();
        $this->menuModel = new MenuModel();
        
        $this->data['menu'] = $this->menuModel->getMenu();
        
    }

    protected function _init_seo($page): void
    {
        $this->data['seo_title'] = (isset($page['seoTitle'])) ? $page['seoTitle'] : "";
        $this->data['seo_keywords'] = (isset($page['seoKeywords'])) ? $page['seoKeywords'] : "";
        $this->data['seo_desc'] = (isset($page['seoDesc'])) ? $page['seoDesc'] : "";
    }

       private function _define_constants(): void
    {
        $constants = $this->constantsModel->find();
        $lang = get_lang();
        foreach ($constants as $constant) {
            if (!defined($constant['name'])) {
                define($constant['name'], $constant[$lang]);
            }
        }
    }
}
