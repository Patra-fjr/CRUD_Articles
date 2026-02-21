<?= $this->extend('articles/layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Daftar Artikel</h4>
    <a href="/articles/create" class="btn btn-success btn-sm">+ Tambah Artikel</a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($result)): ?>
                <?php foreach ($result as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="/uploads/<?= $row['gambar'] ?>" width="80" height="60" style="object-fit:cover; border-radius:4px;">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($row['judul']) ?></td>
                    <td><?= esc($row['nama_category']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <a href="/articles/edit/<?= $row['id_article'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="/articles/delete/<?= $row['id_article'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus artikel ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">Belum ada artikel.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $pager->links() ?>

<?= $this->endSection() ?>