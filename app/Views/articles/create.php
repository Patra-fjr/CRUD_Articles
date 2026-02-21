<?= $this->extend('articles/layout') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Tambah Artikel</h4>

<?= form_open_multipart('/articles/store') ?>
<?= csrf_field() ?>

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" value="<?= old('judul') ?>"
        class="form-control <?= $validation->hasError('judul') ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $validation->getError('judul') ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Isi</label>
    <textarea name="isi" rows="5"
        class="form-control <?= $validation->hasError('isi') ? 'is-invalid' : '' ?>"><?= old('isi') ?></textarea>
    <div class="invalid-feedback"><?= $validation->getError('isi') ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="id_category" class="form-select <?= $validation->hasError('id_category') ? 'is-invalid' : '' ?>">
        <option value="">-- Pilih --</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id_category'] ?>" <?= old('id_category') == $cat['id_category'] ? 'selected' : '' ?>>
                <?= esc($cat['nama_category']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= $validation->getError('id_category') ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Upload Gambar</label>
    <input type="file" name="gambar" class="form-control <?= $validation->hasError('gambar') ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $validation->getError('gambar') ?></div>
    <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB</small>
</div>

<a href="/articles" class="btn btn-secondary">Batal</a>
<button type="submit" class="btn btn-primary">Simpan</button>

<?= form_close() ?>

<?= $this->endSection() ?>