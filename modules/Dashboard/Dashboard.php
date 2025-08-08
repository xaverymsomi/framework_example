<?php

/**
 * Description of index
 *
 * @author Developer
 */

namespace Modules\Dashboard;

use Libs\Auth;
use Libs\Controller;
use Libs\Perm_Auth;

class Dashboard extends Controller
{
    public $module = 'Dashboard';
    public $model;

    function __construct()
    {
        parent::__construct();
        $this->model = new Dashboard_Model();
        Auth::checkLogin();
    }

    function index() : void
    {
        $this->view->title = 'Home';
        $this->render('index');
    }

    function fetch_dashboard_data() : void
    {
        $this->renderJson('fetch_dashboard_data');
    }
}
