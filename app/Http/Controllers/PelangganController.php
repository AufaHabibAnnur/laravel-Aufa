<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Pelanggan;
class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){
    $filterableColumns = ['gender'];

    $searchableColumns = ['first_name','last_name','email'];

    $data['dataPelanggan'] = Pelanggan::filter($request, $filterableColumns)
        ->search($request, $searchableColumns)
        ->paginate(10)->withQueryString();

    return view('admin.pelanggan.index', $data);
}


    /**
     * Show the form for creating a new resource.
     */
    public function create(){
		return view('admin.pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $data['name'] = $request->name;
    $data['email'] = $request->email;
    $data['password'] = Hash::make($request->password);

    User::create($data);

    return redirect()->route('user.index')
        ->with('success', 'Penambahan Data User Berhasil!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $data['dataPelanggan'] = Pelanggan::findOrFail($id);
    return view('admin.pelanggan.edit', $data);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $pelanggan_id = $id;
    $pelanggan = Pelanggan::findOrFail($pelanggan_id);

    $pelanggan->first_name = $request->first_name;
    $pelanggan->last_name = $request->last_name;
    $pelanggan->birthday = $request->birthday;
    $pelanggan->gender = $request->gender;
    $pelanggan->email = $request->email;
    $pelanggan->phone = $request->phone;

    $pelanggan->save();
    return redirect()->route('pelanggan.index')->with('success','Perubahan Data Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

    $user->delete();
    return redirect()->route('pelanggan.index')->with('success','Data berhasil dihapus');
    }
}
