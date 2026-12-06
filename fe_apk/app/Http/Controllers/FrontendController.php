<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class FrontendController extends Controller
{
    /**
     * Display the main catalog page.
     */
    public function index(): View
    {
        return view('index');
    }

    /**
     * Display the authentication login page.
     */
    public function login(): View
    {
        return view('pages.auth.login');
    }

    /**
     * Display the authentication register page.
     */
    public function register(): View
    {
        return view('pages.auth.register');
    }

    /**
     * Display the user order history page.
     */
    public function orders(): View
    {
        return view('orders.index');
    }
}
