<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated($request, $user)
    {
        // Redirect Agent logistique and Agent magasin to transfert-fabrication index
        if ($user->role && in_array($user->role->label, ['Agent logistique', 'Agent magasin'])) {
            return redirect()->route('transfert-fabrication.index');
        }
        
        // Default redirect for other users
        return redirect()->intended($this->redirectTo);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
     public function username(){
        {
            $login_type = filter_var(request()->input('name'), FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
            request()->merge([
                $login_type => request()->input('name')
            ]);
            return $login_type;
        }
    }
}
