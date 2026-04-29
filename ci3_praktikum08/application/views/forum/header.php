<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Forum Suaradaya'; ?> - CI3</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #0f1923 0%, #1a2535 50%, #0f1923 100%);
            min-height: 100vh;
            line-height: 1.6; 
        }

        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            padding: 20px; 
        }

        /* ===== HEADER ===== */
        header { 
            background: rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: white; 
            padding: 18px 0; 
            margin-bottom: 30px; 
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        header .container { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        header h1 { 
            font-size: 1.6em;
            color: #f97316;
            font-weight: 700;
        }
        header p  { 
            font-size: 0.85em; 
            color: rgba(255,255,255,0.6);
            margin-top: 2px;
        }
        .user-badge { 
            font-size: 13px;
            background: rgba(255,255,255,0.1); 
            padding: 8px 14px; 
            border-radius: 20px;
            color: #93c5fd;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.15);
        }

        /* ===== NAV ===== */
        .nav { 
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(8px);
            padding: 12px 0; 
            margin-bottom: 30px; 
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 12px; 
        }
        .nav ul { 
            list-style: none; 
            display: flex; 
            justify-content: center; 
            gap: 20px; 
        }
        .nav a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            padding: 10px 20px; 
            border-radius: 8px; 
            transition: all 0.3s;
            font-weight: 500;
            font-size: 14px;
        }
        .nav a:hover { 
            background: rgba(249, 115, 22, 0.2);
            color: #f97316; 
        }
        .nav .nav-logout { 
            color: rgba(255, 100, 100, 0.8); 
        }
        .nav .nav-logout:hover { 
            background: rgba(220, 53, 69, 0.2);
            color: #ff6b6b; 
        }

        /* ===== ALERTS ===== */
        .alert { 
            padding: 15px 20px; 
            border-radius: 10px; 
            margin-bottom: 20px; 
            animation: slideDown 0.3s ease;
            font-size: 14px;
        }
        @keyframes slideDown { 
            from { opacity:0; transform:translateY(-10px); } 
            to   { opacity:1; transform:translateY(0); } 
        }
        .alert-success { 
            background: rgba(34, 197, 94, 0.15);
            border-left: 4px solid #22c55e; 
            color: #86efac; 
        }
        .alert-error { 
            background: rgba(239, 68, 68, 0.15);
            border-left: 4px solid #ef4444; 
            color: #fca5a5; 
        }

        /* ===== BUTTONS ===== */
        .btn { 
            display: inline-block; 
            padding: 10px 20px; 
            text-decoration: none; 
            border-radius: 8px; 
            cursor: pointer; 
            border: none; 
            font-size: 14px; 
            font-weight: 600; 
            transition: all 0.3s; 
        }
        .btn-primary { 
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); 
            color: white; 
        }
        .btn-primary:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.4); 
        }
        .btn-success { 
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: white; 
        }
        .btn-success:hover { 
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
        }
        .btn-danger { 
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.4);
        }
        .btn-danger:hover { 
            background: rgba(239, 68, 68, 0.35);
            color: #fff;
        }
        .btn-warning { 
            background: rgba(234, 179, 8, 0.2);
            color: #fde047;
            border: 1px solid rgba(234, 179, 8, 0.4);
        }
        .btn-warning:hover { 
            background: rgba(234, 179, 8, 0.35);
            color: #fff;
        }
        .btn-info { 
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            border: 1px solid rgba(59, 130, 246, 0.4);
        }
        .btn-info:hover { 
            background: rgba(59, 130, 246, 0.35);
            color: #fff;
        }

        /* ===== CARD ===== */
        .card { 
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px; 
            padding: 28px; 
            margin-bottom: 20px; 
        }

        /* ===== FORM ===== */
        .form-group { 
            margin-bottom: 20px; 
        }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: rgba(255,255,255,0.85);
            font-size: 14px;
        }
        .form-group input[type="text"],
        .form-group textarea,
        .form-group input[type="file"] { 
            width: 100%; 
            padding: 12px; 
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15); 
            border-radius: 8px; 
            font-size: 14px; 
            transition: border-color 0.3s;
            font-family: inherit;
            color: white;
        }
        .form-group input[type="text"]::placeholder,
        .form-group textarea::placeholder {
            color: rgba(255,255,255,0.35);
        }
        .form-group input[type="text"]:focus,
        .form-group textarea:focus { 
            outline: none; 
            border-color: #f97316;
            background: rgba(255,255,255,0.10);
        }
        .form-group textarea { 
            min-height: 120px; 
            resize: vertical;
            color: white;
        }

        /* ===== POST CARDS ===== */
        .post-card { 
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 14px; 
            padding: 22px; 
            margin-bottom: 14px; 
            transition: transform 0.2s, box-shadow 0.2s; 
        }
        .post-card:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            border-color: rgba(249, 115, 22, 0.25);
        }
        .post-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 12px; 
        }
        .post-nama { 
            font-weight: 700; 
            color: #f97316;
            font-size: 15px; 
        }
        .post-waktu { 
            font-size: 12px; 
            color: rgba(255,255,255,0.35);
        }
        .post-isi { 
            font-size: 14px; 
            line-height: 1.7; 
            color: rgba(255,255,255,0.75);
            white-space: pre-wrap; 
        }
        .post-foto { 
            margin-top: 12px; 
        }
        .post-foto img { 
            max-width: 220px; 
            border-radius: 10px; 
            border: 1px solid rgba(255,255,255,0.1); 
            box-shadow: 0 4px 12px rgba(0,0,0,0.3); 
        }
        .post-actions { 
            margin-top: 14px; 
            display: flex; 
            gap: 8px; 
        }

        /* ===== DETAIL ===== */
        .post-detail-image { 
            max-width: 500px; 
            width: 100%; 
            height: auto; 
            border-radius: 12px; 
            box-shadow: 0 8px 24px rgba(0,0,0,0.4); 
            margin: 20px 0;
            border: 1px solid rgba(255,255,255,0.1);
        }
        .post-image { 
            max-width: 80px; 
            height: auto; 
            border-radius: 6px; 
        }

        /* ===== UTILS ===== */
        .text-center { text-align: center; }
        .back-link   { display: inline-block; margin-bottom: 20px; }
        .actions     { display: flex; gap: 5px; }

        /* ===== FOOTER ===== */
        footer { 
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(8px);
            border-top: 1px solid rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.45);
            text-align: center; 
            padding: 20px 0; 
            margin-top: 50px; 
            font-size: 13px; 
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div>
            <h1>💬 Forum Suaradaya</h1>
            <p>Suara Warga & Pemberdayaan SDM di Pedesaan</p>
        </div>
        <div class="user-badge">
            👤 <b><?php echo $this->session->userdata('nama_user'); ?></b>
            &nbsp;[<?php echo $this->session->userdata('role'); ?>]
        </div>
    </div>
</header>

<div class="container">
    <div class="nav">
        <ul>
            <li><a href="<?php echo base_url('forum'); ?>">🏠 Beranda</a></li>
            <li><a href="<?php echo base_url('forum/create'); ?>">✏️ Tulis Postingan</a></li>
            <li><a href="<?php echo base_url('auth/logout'); ?>" class="nav-logout">🚪 Logout</a></li>
        </ul>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">✓ <?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-error">✗ <?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php /* ======= KONTEN HALAMAN DI SINI ======= */ ?>
</body>
</html>