
<a href="<?php echo base_url('forum'); ?>" class="back-link btn btn-info">← Kembali</a>

<div class="card">
    <h2>✏️ Edit Postingan</h2>
    <hr style="margin:20px 0; border:none; border-top:2px solid #e0e0e0;">

    <?php echo form_open_multipart('forum/update/' . $post->id); ?>

        <div class="form-group">
            <label for="isi_post">Isi Postingan <span style="color:red;">*</span></label>
            <textarea name="isi_post" id="isi_post" required><?php echo set_value('isi_post', $post->isi_post); ?></textarea>
        </div>

        <div class="form-group">
            <label for="foto">Foto Baru</label>

            <?php if ($post->foto_url): ?>
            <div style="margin-bottom:10px;">
                <p style="margin-bottom:8px; font-weight:500;">Foto saat ini:</p>
                <img src="<?php echo $post->foto_url; ?>"
                     alt="Foto postingan"
                     style="max-width:200px; border-radius:8px; box-shadow:0 2px 4px rgba(0,0,0,0.1);">
            </div>
            <?php endif; ?>

            <input type="file" name="foto" id="foto" accept="image/jpeg,image/jpg,image/png,image/gif">
            <small style="display:block; margin-top:5px; color:#666;">
                Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.
                <?php if ($post->foto_url): ?>
                    <br>Kosongkan untuk mempertahankan foto lama.
                <?php endif; ?>
            </small>
        </div>

        <div style="display:flex; gap:10px; margin-top:30px;">
            <button type="submit" class="btn btn-success">Update Postingan</button>
            <a href="<?php echo base_url('forum'); ?>" class="btn btn-danger">Batal</a>
        </div>

    <?php echo form_close(); ?>
</div>

