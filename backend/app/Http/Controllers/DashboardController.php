<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\user;
use App\Services\IDashboardService;

class DashboardController extends Controller
{
    public IDashboardService $dashboardService;

    function __construct(IDashboardService $_dashboardService){
        $this->dashboardService = $_dashboardService;
    }

    public function index(user $user)
    {

    }
}
