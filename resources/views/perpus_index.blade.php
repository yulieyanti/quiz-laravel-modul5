<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }

        /* Navbar */
        .navbar {
            background-color: #1f3c88;
            padding: 15px 30px;
            color: white;
            font-size: 18px;
            font-weight: 600;
        }

        /* Container */
        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        /* Search Bar */
        .search-box {
            margin-bottom: 25px;
        }

        .search-box input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        /* Grid Buku */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .book-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .book-info {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #1f3c88;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
        }

        .btn:hover {
            background: #162d63;
        }

        footer {
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            font-size: 13px;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="navbar">
        📚 Sistem Informasi Perpustakaan STMIK IKMI Cirebon
    </div>

    <div class="container">
        <h2>Daftar Koleksi Buku</h2>

        <div class="search-box">
            <input type="text" placeholder="Cari judul buku...">
        </div>

        <div class="grid">
            @foreach($buku as $index => $item)
            <div class="card">
                <div class="book-title">{{ $item }}</div>
                <div class="book-info">
                    Kode Buku: BK-{{ $index + 100 }} <br>
                    Status: Tersedia
                </div>
                <a href="/koleksi/{{ $index + 100 }}" class="btn">Lihat Detail</a>
            </div>
            @endforeach
        </div>
    </div>

    <footer>
        © 2026 Sistem Informasi Perpustakaan • Laravel 12
    </footer>

</body>
</html>