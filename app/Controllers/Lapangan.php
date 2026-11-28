<?php

namespace App\Controllers;

use App\Models\LapanganModel;

class Lapangan extends BaseController
{
    protected $lapanganModel;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->lapanganModel = new LapanganModel();
    }

    public function index()
    {
        $data = [
            'lapangan' => $this->lapanganModel->findAll(),
            'title'     => 'Data Lapangan'
        ];

        return view('lapangan/index', $data);
    }

    public function tambah()
    {
        return view('lapangan/form', [
            'title'      => 'Tambah Lapangan',
            'action'     => base_url('lapangan/simpan'),
            'lapangan'   => null,
            'validation' => service('validation')
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama_lapangan'  => 'required|min_length[3]|max_length[100]',
            'jenis_olahraga' => 'required|min_length[3]|max_length[100]',
            'harga_per_jam'  => 'required|numeric|greater_than_equal_to[0]',
            'status'         => 'required|in_list[Tersedia,Tidak Tersedia]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $hargaReguler = (int) $this->request->getPost('harga_per_jam');
        $hargaMember  = $this->request->getPost('harga_member');
        if (empty($hargaMember) || (int)$hargaMember <= 0) {
            $hargaMember = (int) round($hargaReguler * 0.8);
        }

        $this->lapanganModel->save([
            'nama_lapangan'  => $this->request->getPost('nama_lapangan'),
            'jenis_olahraga' => $this->request->getPost('jenis_olahraga'),
            'harga_per_jam'  => $hargaReguler,
            'harga_member'   => (int) $hargaMember,
            'status'         => $this->request->getPost('status')
        ]);

        return redirect()->to('/lapangan')->with('success', 'Data lapangan berhasil disimpan.');
    }

    public function edit($id = null)
    {
        $lapangan = $this->lapanganModel->find($id);

        if (! $lapangan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data lapangan tidak ditemukan: ' . $id);
        }

        return view('lapangan/edit', [
            'title'      => 'Edit Lapangan',
            'action'     => base_url('lapangan/update/' . $id),
            'lapangan'   => $lapangan,
            'validation' => service('validation')
        ]);
    }

    public function update($id = null)
    {
        $rules = [
            'nama_lapangan'  => 'required|min_length[3]|max_length[100]',
            'jenis_olahraga' => 'required|min_length[3]|max_length[100]',
            'harga_per_jam'  => 'required|numeric|greater_than_equal_to[0]',
            'status'         => 'required|in_list[Tersedia,Tidak Tersedia]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $hargaReguler = (int) $this->request->getPost('harga_per_jam');
        $hargaMember  = $this->request->getPost('harga_member');
        if (empty($hargaMember) || (int)$hargaMember <= 0) {
            $hargaMember = (int) round($hargaReguler * 0.8);
        }

        $this->lapanganModel->save([
            'id_lapangan'    => $id,
            'nama_lapangan'  => $this->request->getPost('nama_lapangan'),
            'jenis_olahraga' => $this->request->getPost('jenis_olahraga'),
            'harga_per_jam'  => $hargaReguler,
            'harga_member'   => (int) $hargaMember,
            'status'         => $this->request->getPost('status')
        ]);

        return redirect()->to('/lapangan')->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function hapus($id = null)
    {
        $lapangan = $this->lapanganModel->find($id);

        if (! $lapangan) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data lapangan tidak ditemukan: ' . $id);
        }

        $this->lapanganModel->delete($id);

        return redirect()->to('/lapangan')->with('success', 'Data lapangan berhasil dihapus.');
    }
}
