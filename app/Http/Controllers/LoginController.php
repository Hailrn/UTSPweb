<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MainController;

class LoginController extends Controller
{
    public $appDataSession; 
    
    protected $mainController;

    public function checkSession(){
        $this->appDataSession = Session::all();
        $this->mainController = new MainController();
        if (is_null($this->appDataSession)) {
             $this->appDataSession = [];
        }
    }

    public function showLoginForm()
    {
        $this->checkSession();

        if (empty($this->appDataSession['app_data'] ?? [])) {
            $this->mainController->startUp();
            $this->checkSession();
        } 
        if ($this->appDataSession['logged_in'] ?? false) {
            return Redirect::route('dashboard');
        }
        
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $this->checkSession();
        
        $credentials = $request->only('username', 'password');
        
        $appData = $this->appDataSession['app_data'] ?? [];
        $users = $appData['users'] ?? [];

        $authenticatedUser = null;
        foreach ($users as $user) {
            if ($user['username'] === $credentials['username'] && $user['password'] === $credentials['password']) {
                $authenticatedUser = $user;
                break;
            }
        }
        
        if ($authenticatedUser) {
            Session::put('logged_in', true);
            Session::put('user_details', $authenticatedUser); 
            
            return Redirect::route('dashboard'); 
        }
        
        return Redirect::back()->withErrors(['login' => 'Username atau password salah!']);
    }

    public function logout()
    {
        Session::flush();
        return Redirect::route('login');
    }
}