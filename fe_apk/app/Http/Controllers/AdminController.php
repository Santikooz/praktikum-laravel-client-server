<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AdminController extends Controller
{
    /**
     * Display the Admin Dashboard page.
     */
    public function index(): View
    {
        return view('admin.index');
    }
}
