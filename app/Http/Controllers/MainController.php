<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Session;

class MainController extends Controller
{
    function startUp(){
        $dataController = new DataController();
        $appData = $dataController->generateData();

        Session::put('app_data', $appData);
    }
}
