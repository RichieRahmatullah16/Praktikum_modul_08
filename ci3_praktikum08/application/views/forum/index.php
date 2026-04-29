
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>Semua Postingan</h2>
        <a href="<?php echo base_url('forum/create'); ?>" class="btn btn-success">+ Tulis Postingan</a>
    </div>

    <?php if (empty($posts)): ?>
        <div class="text-center" style="padding:40px;">
            <p style="font-size:18px; color:#666;">Belum ada postingan. Jadilah yang pertama!</p>
            <a href="<?php echo base_url('forum/create'); ?>" class="btn btn-primary" style="margin-top:20px;">Tulis Sekarang</a>
        </div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
        <div class="post-card">
            <div class="post-header">
                <span class="post-nama">👤 <?php echo htmlspecialchars($post->nama_user); ?></span>
                <span class="post-waktu"><?php echo date('d M Y, H:i', strtotime($post->created_at)); ?></span>
            </div>

            <div class="post-isi">
                <?php echo nl2br(htmlspecialchars(substr($post->isi_post, 0, 200))); ?>
                <?php echo strlen($post->isi_post) > 200 ? '...' : ''; ?>
            </div>

          <?php if (!empty($post->foto)): ?>
            <div class="post-foto">
            <img src="<?php echo base_url('uploads/forum/' . $post->foto); ?>" alt="Foto postingan" class="post-image">
            </div>
            <?php endif; ?>

            <div class="post-actions">
                <a href="<?php echo base_url('forum/show/' . $post->id); ?>" class="btn btn-info">👁 Lihat</a>

                <?php
                $is_owner = ($post->nama_user === $this->session->userdata('nama_user'));
                $is_admin = ($this->session->userdata('role') === 'admin');
                if ($is_owner || $is_admin):
                ?>
                <a href="<?php echo base_url('forum/edit/' . $post->id); ?>" class="btn btn-warning">✏️ Edit</a>
                <a href="<?php echo base_url('forum/delete/' . $post->id); ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Yakin ingin menghapus postingan ini?')">🗑️ Hapus</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

