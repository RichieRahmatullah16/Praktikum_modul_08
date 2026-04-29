<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Forum Suaradaya</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body { 
            font-family:'Segoe UI',sans-serif; 
            background: linear-gradient(135deg, #0f1923 0%, #1a2535 50%, #0f1923 100%);
            min-height:100vh; 
            display:flex; 
            align-items:center; 
            justify-content:center; 
        }

        .card { 
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.12);
            padding:40px 36px; 
            border-radius:16px; 
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            width:400px; 
        }

        .logo { text-align:center; margin-bottom:30px; }
        .logo h2 { 
            color: #f97316; 
            font-size:24px; 
            font-weight: 700;
        }
        .logo p { 
            color: rgba(255,255,255,0.45); 
            font-size:13px; 
            margin-top:6px; 
        }

        label { 
            display:block; 
            font-size:13px; 
            font-weight:600; 
            margin-bottom:5px; 
            margin-top:16px; 
            color: rgba(255,255,255,0.75);
        }

        input { 
            width:100%; 
            padding:11px 13px; 
            background: rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.15); 
            border-radius:8px; 
            font-size:14px; 
            color: white;
            transition:border-color 0.3s; 
        }
        input::placeholder { color: rgba(255,255,255,0.3); }
        input:focus { 
            outline:none; 
            border-color: #f97316;
            background: rgba(255,255,255,0.11);
        }

        .alert-error { 
            background: rgba(239,68,68,0.15);
            border-left:4px solid #ef4444; 
            color: #fca5a5; 
            padding:11px 14px; 
            border-radius:8px; 
            font-size:13px; 
            margin-bottom:6px; 
        }
        .alert-success { 
            background: rgba(34,197,94,0.15);
            border-left:4px solid #22c55e; 
            color: #86efac; 
            padding:11px 14px; 
            border-radius:8px; 
            font-size:13px; 
            margin-bottom:6px; 
        }

        button { 
            width:100%; 
            margin-top:22px; 
            padding:12px; 
            background: linear-gradient(135deg, #f97316, #ea580c);
            color:white; 
            border:none; 
            border-radius:8px; 
            font-size:15px; 
            font-weight:600; 
            cursor:pointer; 
            transition: all 0.3s;
        }
        button:hover { 
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(249,115,22,0.4);
        }

        .footer-link { 
            text-align:center; 
            margin-top:18px; 
            font-size:13px; 
            color: rgba(255,255,255,0.4);
        }
        .footer-link a { 
            color: #f97316; 
            text-decoration:none; 
            font-weight:600; 
        }
        .footer-link a:hover { 
            color: #fb923c;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <h2>💬 Forum Suaradaya</h2>
        <p>Silakan login untuk melanjutkan</p>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert-error"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert-success"><?php echo $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <?php echo form_open('auth/proses_login'); ?>
        <label>Username</label>
        <input type="text" name="username" required
               value="<?php echo set_value('username'); ?>"
               placeholder="Masukkan username">

        <label>Password</label>
        <input type="password" name="password" required placeholder="Masukkan password">

        <button type="submit">Login</button>
    <?php echo form_close(); ?>

    <div class="footer-link">
        Belum punya akun? <a href="<?php echo base_url('auth/register'); ?>">Daftar di sini</a>
    </div>
</div>
</body>
</html>