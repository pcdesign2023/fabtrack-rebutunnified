<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

class ConfirmPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Confirm Password Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password confirmations and
    | uses a simple trait to include the behavior. You're free to explore
    | this trait and override any functions that require customization.
    |
    */

    use ConfirmsPasswords;

    /**
     * Where to redirect users when the intended url fails.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Get the post password confirmation redirect path.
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

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
}
