<?= $this->extend('articles/layout') ?>
<?= $this->section('content') ?>

<h4 class="fw-bold mb-4">Edit Artikel</h4>

<?= form_open_multipart('/articles/update/' . $article['id_article']) ?>
<?= csrf_field() ?>

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="judul" value="<?= old('judul', $article['judul']) ?>"
        class="form-control <?= $validation->hasError('judul') ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $validation->getError('judul') ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Isi</label>
    <textarea name="isi" rows="5"
        class="form-control <?= $validation->hasError('isi') ? 'is-invalid' : '' ?>"><?= old('isi', $article['isi']) ?></textarea>
    <div class="invalid-feedback"><?= $validation->getError('isi') ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="id_category" class="form-select <?= $validation->hasError('id_category') ? 'is-invalid' : '' ?>">
        <option value="">-- Pilih --</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id_category'] ?>"
                <?= old('id_category', $article['id_category']) == $cat['id_category'] ? 'selected' : '' ?>>
                <?= esc($cat['nama_category']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <div class="invalid-feedback"><?= $validation->getError('id_category') ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Upload Gambar Baru</label>
    <input type="file" name="gambar" class="form-control <?= $validation->hasError('gambar') ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $validation->getError('gambar') ?></div>
    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG. Maks: 2MB</small>
    <?php if (!empty($article['gambar'])): ?>
        <div class="mt-2">
            <p class="mb-1">Gambar saat ini:</p>
            <img src="/uploads/<?= $article['gambar'] ?>" width="150" style="border-radius:6px;">
        </div>
    <?php endif; ?>
</div>

<a href="/articles" class="btn btn-secondary">Batal</a>
<button type="submit" class="btn btn-primary">Update</button>

<?= form_close() ?>

<?= $this->endSection() ?>