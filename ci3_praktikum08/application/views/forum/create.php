
<a href="<?php echo base_url('forum'); ?>" class="back-link btn btn-info">← Kembali</a>

<div class="card">
    <h2>✏️ Tulis Postingan Baru</h2>
    <hr style="margin:20px 0; border:none; border-top:2px solid #e0e0e0;">

    <?php echo form_open_multipart('forum/store'); ?>

        <div class="form-group">
            <label for="isi_post">Isi Postingan <span style="color:red;">*</span></label>
            <textarea name="isi_post"
                      id="isi_post"
                      placeholder="Apa yang ingin kamu bagikan?"
                      required><?php echo set_value('isi_post'); ?></textarea>
        </div>

        <div class="form-group">
            <label for="foto">Foto (opsional)</label>
            <input type="file" name="foto" id="foto" accept="image/jpeg,image/jpg,image/png,image/gif">
            <small style="display:block; margin-top:5px; color:#666;">
                Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.
            </small>
        </div>

        <div style="display:flex; gap:10px; margin-top:30px;">
            <button type="submit" class="btn btn-success">Simpan Postingan</button>
            <a href="<?php echo base_url('forum'); ?>" class="btn btn-danger">Batal</a>
        </div>

    <?php echo form_close(); ?>
</div>

