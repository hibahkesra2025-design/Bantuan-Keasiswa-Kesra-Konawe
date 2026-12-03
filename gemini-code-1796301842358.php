<?php
session_start();

// Jika sudah login, langsung arahkan ke admin.php
if (!empty($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit;
}

// Kredensial admin contoh (ganti username dan hash password di produksi)
$admin_user = "admin";
$admin_pass_hash = password_hash("AdminBeasiswa2026!", PASSWORD_DEFAULT);

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === $admin_user && password_verify($password, $admin_pass_hash)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Portal Bantuan Beasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="mb-6">
            <span class="text-xs font-semibold uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full">
                Area Terbatas
            </span>
            <h1 class="text-2xl font-bold text-slate-900 mt-3">Login Admin Verifikasi</h1>
            <p class="text-sm text-slate-500 mt-1">Masuk untuk memeriksa 7 dokumen persyaratan dan memperbarui status pendaftar.</p>
        </div>

        <?php if ($error): ?>
            <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded-xl text-sm">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4 text-sm">
            <div>
                <label class="block font-semibold mb-1">Username</label>
                <input type="text" name="username" required autocomplete="username"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>
            <div>
                <label class="block font-semibold mb-1">Password</label>
                <input type="password" name="password" required autocomplete="current-password"
                    class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>
            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-xl transition">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-slate-100 flex justify-between items-center text-xs text-slate-500">
            <span>Default: <code class="bg-slate-100 px-1.5 py-0.5 rounded">admin</code> / <code class="bg-slate-100 px-1.5 py-0.5 rounded">AdminBeasiswa2026!</code></span>
            <a href="index.php" class="text-blue-700 hover:underline font-semibold">← Form Pendaftaran</a>
        </div>
    </div>
</body>
</html>