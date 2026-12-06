<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index(): View
    {
        //get users API dari server
        $send_request = Http::get('http://localhost:8000/api/v1/users');

        //membuat json menjadi array
        $response = $send_request->json();

        // memanggil view user
        return view('users.index', $response);
    }


    public function create()
    {
        $data = array();

        return view('users.create', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        //validate form
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'address' => 'required',
            'house_number' => 'required',
            'phone_number' => 'required',
            'city' => 'required',
            'roles' => 'required',
        ]);

        // request untuk simpan data ke server
        $send_request = Http::post('http://localhost:8000/api/v1/users', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'address' => $request->address,
            'house_number' => $request->house_number,
            'phone_number' => $request->phone_number,
            'city' => $request->city,
            'roles' => $request->roles
        ]);

        $response = $send_request->json();

        if ($response['status'] == true) {
            return redirect()->route('users.index')->with([
                'success' => 'Data Berhasil Disimpan!'
            ]);
        } else {
            return redirect()->route('users.index')->with([
                'error' => 'Data gagal Disimpan!'
            ]);
        }
    }
    public function show(string $id): View|RedirectResponse
    {
        //request get user dengan parameter ID ke server
        $response = Http::get("http://localhost:8000/api/v1/users/{$id}");

        // membuat notifikasi dari respon yang dihasilkan
        if ($response['status'] == true) {
            $dt = $response->json()['data'];
            return view('users.show', compact('dt'));
        } else {
            return redirect()->route('users.index')->with([
                'error' => 'Data tidak ditemukan'
            ]);
        }
    }

    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'address' => 'required',
            'house_number' => 'required',
            'phone_number' => 'required',
            'city' => 'required',
            'roles' => 'required',
        ]);
        // request ke server untuk melakukan update
        $send_request = Http::post("http://localhost:8000/api/v1/users/{$id}", [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'address' => $request->address,
            'house_number' => $request->house_number,
            'phone_number' => $request->phone_number,
            'city' => $request->city,
            'roles' => $request->roles,
            '_method' => 'PATCH'
        ]);

        $response = $send_request->json();

        if ($response['status'] == true) {
            return redirect()->route('users.index')->with(['success' => 'Data Berhasil Disimpan!']);
        } else {
            return redirect()->route('users.index')->with(['error' => 'Data gagal Disimpan!']);
        }
    }

    public function destroy($id): RedirectResponse
    {
        //delete user by ID
        $response = Http::delete("http://localhost:8000/api/v1/users/{$id}");

        if ($response['status'] == true) {
            return redirect()->route('users.index')->with(['success' => 'Data Berhasil Dihapus!']);
        } else {
            return redirect()->route('users.index')->with(['error' => 'Data tidak ditemukan']);
        }
    }
}
