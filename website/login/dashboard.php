<?php
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body { background-color: #f1f1f1; }
        .dashboard-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center">
        <h2>Selamat datang, <?php echo htmlspecialchars($username); ?>!</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    <hr>
    
    <h4>Kelola Artikel</h4>
    <p>Di sini Anda dapat mengunggah atau mengedit artikel.</p>
    
    <form action="#" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="articleTitle" class="form-label">Judul Artikel</label>
            <input type="text" class="form-control" id="articleTitle" name="articleTitle" required>
        </div>
        <div class="mb-3">
            <label for="articleContent" class="form-label">Isi Artikel</label>
            <textarea class="form-control" id="articleContent" name="articleContent" rows="10" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Unggah Artikel</button>
    </form>

</div>
</body>
</html>