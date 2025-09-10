<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal Nomer 2</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 30px;
            background: #f8f8f8;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            text-align: center;
            margin: 30px 0;
        }

        input[type="text"] {
            padding: 10px;
            width: 400px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            padding: 10px;
            width: 100px;
            border: 1px solid #28a745;
            border-radius: 10px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
        }

        button:hover {
            background-color: #28a745;
            color: white;
            cursor: pointer;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        .result-info {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            color: #555;
        }

        .no-result {
            text-align: center;
            color: #dc3545;
            font-weight: bold;
            margin: 30px 0;
            font-size: 18px;
        }

        table {
            border-collapse: collapse;
            width: 60%;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
    </style>
</head>

<body>
    <h2> Search By Hobi </h2>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Masukkan kata kunci hobi (misal: Renang, Futsal, dll)"
            value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit">Cari Hobi</button>
    </form>

    <?php
    // Koneksi Ke Database
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'testdb';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        if ($search !== '') {
            $stmt = $pdo->prepare("
            SELECT h.hobi, COUNT(h.person_id) AS jumlah_person
            FROM hobi h
            INNER JOIN person p ON h.person_id = p.id
            WHERE h.hobi LIKE ? 
            GROUP BY h.hobi
            ORDER BY jumlah_person DESC");
            $stmt->execute(["%$search%"]);
        } else {
            $stmt = $pdo->query("
            SELECT h.hobi, COUNT(h.person_id) AS jumlah_person
            FROM hobi h
            INNER JOIN person p ON h.person_id = p.id
            GROUP BY h.hobi
            ORDER BY jumlah_person DESC");
        }
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $count = count($rows);

        echo "<div class='result-info'>Ditemukan $count hobi yang valid.</div>";
        if ($count > 0) {
            echo "<table>";
            echo "<tr><th>Hobi</th><th>Jumlah Person</th></tr>";

            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['hobi']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jumlah_person']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='result-info'>Tidak ada hobi yang ditemukan.</div>";
        }
    } catch (PDOException $e) {
        echo "Koneksi atau Query Gagal: " . $e->getMessage();
    }
    ?>
</body>

</html>