<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Access denied</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            background: radial-gradient(1000px at top, #020617, #020617);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: system-ui, sans-serif;
        }

        .denied-box {
            background: rgba(255,255,255,0.06);
            border-radius: 20px;
            padding: 32px;
            max-width: 400px;
            text-align: center;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .denied-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .denied-title {
            font-size: 24px;
            font-weight: 800;
            color: #ef4444;
            margin-bottom: 10px;
        }

        .denied-text {
            color: #e5e7eb;
            font-size: 14px;
            line-height: 1.6;
        }

        .denied-actions {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn-back {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 999px;
            padding: 10px 22px;
            border: none;
            font-weight: 800;
            color: #020617;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-logout {
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 999px;
            padding: 10px 20px;
            color: #e5e7eb;
            background: transparent;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="denied-box">
    <div class="denied-icon">🚫</div>
    <div class="denied-title">Access denied</div>
    <div class="denied-text">
        You do not have permission to access this page.<br>
        This section is restricted to administrators only.
    </div>

    <div class="denied-actions">
<button class="btn-back" onclick="history.back()">Back</button>
        <a href="<?= BASE_URL ?>/index.php?url=auth/logout" class="btn-logout">Logout</a>
    </div>
</div>

</body>
</html>
