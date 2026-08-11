<?php

namespace App\Controllers\Admin;

use App\Models\ArtikelModel;
use CodeIgniter\Controller;

class Artikel extends Controller
{
    public function index()
    {
        $model = new ArtikelModel();
        $data['artikel'] = $model->findAll();
        return view('artikel/index', $data);
    }

    public function detail($id)
    {
        $model = new ArtikelModel();
        $data['artikel'] = $model->find($id);
        return view('artikel/detail', $data);
    }

    public function create()
    {
        return view('artikel/create');
    }

    public function store()
    {
        $model = new ArtikelModel();

        // validasi
        $validation = \Config\Services::validation();
        $validation->setRules([
            'judul'   => 'required|min_length[10]',
            'penulis' => 'required|min_length[3]',
            'kategori' => 'required',
            'isi'     => 'required',
            'gambar'  => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,2048]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // upload file
        $file = $this->request->getFile('gambar');
        $newName = $file->getRandomName();
        $file->move('uploads', $newName);

        $model->save([
            'judul'   => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'kategori' => $this->request->getPost('kategori'),
            'isi'     => $this->request->getPost('isi'),
            'tanggal' => date('Y-m-d'),
            'gambar'  => $newName
        ]);

        return redirect()->to('/admin/artikel');
    }


    public function edit($id)
    {
        $model = new ArtikelModel();
        $data['artikel'] = $model->find($id);
        return view('admin/artikel/edit', $data);
    }

    public function update($id)
    {
        $model = new ArtikelModel();
        $model->update($id, [
            'judul'   => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'kategori' => $this->request->getPost('kategori'),
            'isi'     => $this->request->getPost('isi'),
            'gambar'  => $this->request->getPost('gambar')
        ]);
        return redirect()->to('/admin/artikel');
    }

    public function delete($id)
    {
        $model = new ArtikelModel();
        $model->delete($id);
        return redirect()->to('/admin/artikel');
    }
}
