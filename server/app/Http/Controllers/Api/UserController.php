<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Http\Resources\PostResource;

use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        //script ini digunakan jika menampilkan data dengan menggunakan paging
        // $posts = User::latest()->paginate(5);

        // script ini tanpa menggunakan paging, paging diatur oleh template
        $posts = User::all();

        // membuat response sesuai format yang dibuat pada API RESOURCE (status, message, data)
        return new PostResource(true, 'List Data Posts', $posts);
    }

    public function store(Request $request)
    {
        // validate form
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'address' => 'required',
            'house_number' => 'required',
            'phone_number' => 'required',
            'city' => 'required',
            'roles' => 'required',
        ]);

        // check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // create user
        $post = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'address' => $request->address,
            'house_number' => $request->house_number,
            'phone_number' => $request->phone_number,
            'city' => $request->city,
            'roles' => $request->roles,
        ]);

        // return response
        return new PostResource(true, 'Data Post Berhasil Ditambahkan.', $post);
    }
    public function show($id)
    {
        //find user by ID
        $post = User::find($id);

        //return single post as a resource
        return new PostResource(true, 'Detail Data Post', $post);
    }
    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'name'         => 'required',
            'email'        => 'required',
            'password'     => 'required',
            'address'      => 'required',
            'house_number' => 'required',
            'phone_number' => 'required',
            'city'         => 'required',
            'roles'        => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $post = User::find($id);
        $post->update([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => $request->password,
            'address'      => $request->address,
            'house_number' => $request->house_number,
            'phone_number' => $request->phone_number,
            'city'         => $request->city,
            'roles'        => $request->roles,
        ]);

        //return response
        return new PostResource(true, 'Data Post Berhasil Diubah!', $post);
    }
    public function destroy($id)
    {
        //find post by ID
        $post = User::find($id);
        $post->delete();

        //return response
        return new PostResource(true, 'Data Post Berhasil Dihapus!', null);
    }
}
