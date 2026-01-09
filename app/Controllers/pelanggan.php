<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelanggan;

    public function __construct()
    {
        $this->pelanggan = new PelangganModel();
    }

    // =====================
    // TAMPIL DATA
    // =====================
    public function index()
    {
        $data['pelanggan'] = $this->pelanggan->findAll();
        return view('pelanggan/index', $data);
    }

    // =====================
    // FORM TAMBAH
    // =====================
    public function create()
    {
        return view('pelanggan/create');
    }

    // =====================
    // SIMPAN DATA
    // =====================
    public function store()
    {
        $this->pelanggan->insert([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat'         => $this->request->getPost('alamat'),
            'telepon'        => $this->request->getPost('telepon'),
        ]);

        return redirect()->to('/pelanggan');
    }

    // =====================
    // FORM EDIT
    // =====================
    public function edit($id)
    {
        $data['pelanggan'] = $this->pelanggan->find($id);
        return view('pelanggan/edit', $data);
    }

    // =====================
    // UPDATE DATA
    // =====================
    public function update($id)
    {
        $this->pelanggan->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'alamat'         => $this->request->getPost('alamat'),
            'telepon'        => $this->request->getPost('telepon'),
        ]);

        return redirect()->to('/pelanggan');
    }

    // =====================
    // HAPUS DATA
    // =====================
    public function delete($id)
    {
        $this->pelanggan->delete($id);
        return redirect()->to('/pelanggan');
    }
}
