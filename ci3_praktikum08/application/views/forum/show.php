
<a href="<?php echo base_url('forum'); ?>" class="back-link btn btn-info">← Kembali</a>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <span class="post-nama" style="font-size:16px; font-weight:700; color:#667eea;">
                👤 <?php echo htmlspecialchars($post->nama_user); ?>
            </span>
        </div>
        <?php
        $is_owner = ($post->nama_user === $this->session->userdata('nama_user'));
        $is_admin = ($this->session->userdata('role') === 'admin');
        if ($is_owner || $is_admin):
        ?>
        <div class="actions">
            <a href="<?php echo base_url('forum/edit/' . $post->id); ?>" class="btn btn-warning">✏️ Edit</a>
            <a href="<?php echo base_url('forum/delete/' . $post->id); ?>"
               class="btn btn-danger"
               onclick="return confirm('Yakin ingin menghapus postingan ini?')">🗑️ Hapus</a>
        </div>
        <?php endif; ?>
    </div>

    <hr style="margin:20px 0; border:none; border-top:2px solid #e0e0e0;">

    <div style="margin-bottom:16px;">
        <p style="color:#666; font-size:14px;">
            <strong>Dibuat:</strong> <?php echo date('d F Y, H:i', strtotime($post->created_at)); ?>
        </p>
        <?php if ($post->updated_at != $post->created_at): ?>
        <p style="color:#666; font-size:14px;">
            <strong>Diperbarui:</strong> <?php echo date('d F Y, H:i', strtotime($post->updated_at)); ?>
        </p>
        <?php endif; ?>
    </div>

    <?php if ($post->foto_url): ?>
    <div style="margin:24px 0;">
        <img src="<?php echo $post->foto_url; ?>"
             alt="Foto postingan"
             class="post-detail-image">
    </div>
    <?php endif; ?>

    <div style="margin-top:20px;">
        <div style="line-height:1.8; color:#444; font-size:15px; white-space:pre-wrap;">
            <?php echo nl2br(htmlspecialchars($post->isi_post)); ?>
        </div>
    </div>
</div>

