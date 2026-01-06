<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LabLoan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
        }
        header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }
        main {
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #ecf0f1;
        }
        button {
            padding: 6px 12px;
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:disabled {
            background: #aaa;
            cursor: not-allowed;
        }
    </style>
</head>
<body>

<header>
    <h2>LabLoan</h2>
    <p>Sistem Sirkulasi Barang Laboratorium</p>
</header>

<main>
    <h3>Daftar Barang Lab</h3>

    <table>
        <tr>
            <th>Nama Barang</th>
            <th>Deskripsi</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach ($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->description }}</td>
            <td>{{ $item->stock }}</td>
            <td>
                @if ($item->stock > 0)
                    <form method="POST" action="/borrow/{{ $item->id }}">
                        @csrf
                        <button type="submit">Pinjam</button>
                    </form>
                @else
                    <button disabled>Habis</button>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</main>

</body>
</html>
