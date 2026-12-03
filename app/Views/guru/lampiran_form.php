<?= $this->extend('layouts/mobile') ?>

<?= $this->section('content') ?>
<h2 class="sdm-header-title">Upload Lampiran</h2>
<form action="<?= base_url('guru/lampiran/upload') ?>" method="post" enctype="multipart/form-data" class="sdm-form">
    <?= csrf_field() ?>
    <div class="sdm-form-group">
        <label for="lampiran">Pilih file (JPG, PNG, PDF, max 2 MB)</label>
        <input type="file" name="lampiran" id="lampiran" accept=".jpg,.jpeg,.png,.pdf" required />
    </div>
    <button type="submit" class="sdm-btn-primary">Unggah</button>
</form>
<?= $this->endSection() ?>
