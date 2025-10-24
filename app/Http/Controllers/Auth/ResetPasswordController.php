<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Get the post password reset redirect path.
     *
     * @return string
     */
    protected function redirectTo()
    {
        // Redirect Agent logistique and Agent magasin to transfert-fabrication index
        if (auth()->user() && auth()->user()->role && in_array(auth()->user()->role->label, ['Agent logistique', 'Agent magasin'])) {
            return route('transfert-fabrication.index');
        }
        
        // Default redirect for other users
        return $this->redirectTo;
    }
}
