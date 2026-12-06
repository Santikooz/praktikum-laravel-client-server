<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Resources\PostResource;

abstract class Controller
{
    public function index()
    {
        // Script ini digunakan jika ingin menampilkan data dengan pagination
        // $posts = User::latest()->paginate(5);

        // Script ini tanpa menggunakan pagination
        $posts = User::all();

        // Membuat response sesuai format API Resource
        return new PostResource(true, 'List Data Posts', $posts);
    }
}