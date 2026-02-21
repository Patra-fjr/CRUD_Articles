<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Articles;
use App\Models\Categories;

class ArticlesController extends BaseController
{
    protected $articleModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->articleModel  = new Articles();
        $this->categoryModel = new Categories();
        helper(['form', 'url']);
    }

    // LIST
    public function index()
    {
        $data = [
            'title'   => 'Daftar Artikel',
            'result'  => $this->articleModel
                ->select('articles.*, categories.nama_category')
                ->join('categories', 'categories.id_category = articles.id_category')
                ->orderBy('articles.created_at', 'DESC')
                ->paginate(10),
            'pager'   => $this->articleModel->pager,
        ];
        return view('articles/list', $data);
    }

    // FORM TAMBAH
    public function create()
    {
        session();
        $data = [
            'title'      => 'Tambah Artikel',
            'categories' => $this->categoryModel->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('articles/create', $data);
    }

    // SIMPAN
    public function store()
    {
        if (!$this->validate([
            'judul'       => 'required|min_length[3]|max_length[200]',
            'isi'         => 'required',
            'id_category' => 'required',
            'gambar'      => 'uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
        ])) {
            return redirect()->to('/articles/create')->withInput();
        }

        // Upload gambar
        $file     = $this->request->getFile('gambar');
        $fileName = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads', $fileName);

        $this->articleModel->save([
            'id_category' => $this->request->getPost('id_category'),
            'judul'       => $this->request->getPost('judul'),
            'isi'         => $this->request->getPost('isi'),
            'gambar'      => $fileName,
        ]);

        session()->setFlashdata('success', 'Artikel berhasil ditambahkan!');
        return redirect()->to('/articles');
    }

    // FORM EDIT
    public function edit($id)
    {
        session();
        $article = $this->articleModel->find($id);
        if (empty($article)) {
            session()->setFlashdata('error', 'Artikel tidak ditemukan!');
            return redirect()->to('/articles');
        }
        $data = [
            'title'      => 'Edit Artikel',
            'article'    => $article,
            'categories' => $this->categoryModel->findAll(),
            'validation' => \Config\Services::validation(),
        ];
        return view('articles/edit', $data);
    }

    // UPDATE
    public function update($id)
    {
        $article = $this->articleModel->find($id);
        if (empty($article)) {
            session()->setFlashdata('error', 'Artikel tidak ditemukan!');
            return redirect()->to('/articles');
        }

        $rules = [
            'judul'       => 'required|min_length[3]|max_length[200]',
            'isi'         => 'required',
            'id_category' => 'required',
        ];

        // Validasi gambar hanya kalau ada file baru
        if ($this->request->getFile('gambar')->isValid()) {
            $rules['gambar'] = 'max_size[gambar,2048]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        $fileName = $article['gambar']; // default pakai gambar lama

        // Kalau ada upload gambar baru
        $file = $this->request->getFile('gambar');
        if ($file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama
            if (!empty($article['gambar']) && file_exists(ROOTPATH . 'public/uploads/' . $article['gambar'])) {
                unlink(ROOTPATH . 'public/uploads/' . $article['gambar']);
            }
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads', $fileName);
        }

        $this->articleModel->update($id, [
            'id_category' => $this->request->getPost('id_category'),
            'judul'       => $this->request->getPost('judul'),
            'isi'         => $this->request->getPost('isi'),
            'gambar'      => $fileName,
        ]);

        session()->setFlashdata('success', 'Artikel berhasil diupdate!');
        return redirect()->to('/articles');
    }

    // DELETE
    public function delete($id)
    {
        $article = $this->articleModel->find($id);
        if (empty($article)) {
            session()->setFlashdata('error', 'Artikel tidak ditemukan!');
            return redirect()->to('/articles');
        }

        // Hapus gambar
        if (!empty($article['gambar']) && file_exists(ROOTPATH . 'public/uploads/' . $article['gambar'])) {
            unlink(ROOTPATH . 'public/uploads/' . $article['gambar']);
        }

        $this->articleModel->delete($id);
        session()->setFlashdata('success', 'Artikel berhasil dihapus!');
        return redirect()->to('/articles');
    }
}
