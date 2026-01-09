<?php

namespace App\Controllers;

use App\Models\TransaksiModel;
use App\Models\PelangganModel;
use App\Models\BarangModel;

class Transaksi extends BaseController
{
    protected $transaksi;
    protected $pelanggan;
    protected $barang;

    public function __construct()
    {
        $this->transaksi = new TransaksiModel();
        $this->pelanggan = new PelangganModel();
        $this->barang = new BarangModel();
    }

    // ======================
    // TAMPIL DATA TRANSAKSI
    // ======================
    public function index()
    {
        $data['transaksi'] = $this->transaksi
        ->select('
            transaksi.id_transaksi,
            transaksi.tanggal,
            transaksi.total,
            pelanggan.nama_pelanggan,
            barang.nama_barang
        ')
        ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
        ->join('barang', 'barang.id_barang = transaksi.id_barang')
        ->findAll();

    return view('transaksi/index', $data);
    }

    // ======================
    // FORM TAMBAH TRANSAKSI
    // ======================
    public function create()
    {
        return view('transaksi/create', [
            'pelanggan' => $this->pelanggan->findAll(),
            'barang' => $this->barang->findAll(),
        ]);
    }

    // ======================
    // SIMPAN TRANSAKSI
    // ======================
    public function store()
{
    $this->transaksi->insert([
        'id_pelanggan' => $this->request->getPost('id_pelanggan'),
        'id_barang'    => $this->request->getPost('id_barang'),
        'tanggal'      => date('Y-m-d'),
        'total'        => $this->request->getPost('total'),
    ]);

    return redirect()->to('/transaksi');
}

    // ======================
    // DETAIL TRANSAKSI
    // ======================
    public function detail($id)
    {
        $data['transaksi'] = $this->transaksi
            ->select('
                transaksi.*,
                pelanggan.nama_pelanggan
            ')
            ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
            ->where('transaksi.id_transaksi', $id)
            ->first();

        return view('transaksi/detail', $data);
    }

    // ======================
    // HAPUS TRANSAKSI
    // ======================
    public function delete($id)
    {
        $this->transaksi->delete($id);
        return redirect()->to('/transaksi');
    }
}
