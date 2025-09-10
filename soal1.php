<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Terakorp Soal 1</title>
    <Style>
        .form-group {
            margin: 10px 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        input[type="text"] {
            width: 100px;
            padding: 5px;
        }

        .input-box {
            margin: 10px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .input-item {
            text-align: center;
            margin: 5px;
        }

        .result {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
            font-family: monospace;
        }
    </Style>
</head>

<body>
    <?php
    // Inisialisasi Variabel
    $jumlah_baris = isset($_POST['baris']) ? (int)$_POST['baris'] : null;
    $jumlah_kolom = isset($_POST['kolom']) ? (int)$_POST['kolom'] : null;
    $data = $_POST['data'] ?? [];
    $show_form2 = false;
    $show_result = false;

    // Cek apakah Sudah ada Input Baris dan Kolom, lalu tampilkan Form 2
    if ($jumlah_baris && $jumlah_kolom && !isset($_POST['submit_data'])) {
        $show_form2 = true;
    } elseif (isset($_POST['submit_data']) && !empty($data)) {
        $show_result = true;
    }
    ?>

    <?php if (!$show_form2 && !$show_result): ?>
        <h3> Halaman No 1</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Inputkan Jumlah Baris: </label>
                <input type="number" name="baris" required>
                <small>Contoh: 1</small>
            </div>
            <div class="form-group">
                <label">Inputkan Jumlah Kolom: </label>
                    <input type="number" name="kolom" required>
                    <small>Contoh: 3</small>
            </div>
            <button type="submit" name="submit_form">SUBMIT</button>
        </form>
    <?php endif; ?>

    <!-- Tampilan 2 -->
    <?php if ($show_form2 && !$show_result): ?>
        <h3>Halaman No 2 </h3>
        <form method="POST" action="">
            <div class="input-box">
                <?php for ($i = 1; $i <= $jumlah_baris; $i++): ?>
                    <?php for ($j = 1; $j <= $jumlah_kolom; $j++): ?>
                        <div class="input-item">
                            <label><?php echo "$i.$j:"; ?></label>
                            <input type="text" name="data[<?php echo "$i.$j"; ?>]" value="<?php echo htmlspecialchars(isset($data["$i.$j"])) ? $data["$i.$j"] : ''; ?>">
                        </div>
                    <?php endfor; ?>
                <?php endfor; ?>
            </div>
            <button type="submit" name="submit_data">SUBMIT</button>
        </form>
    <?php endif; ?>

    <!-- Tampilan 3 -->
    <?php if ($show_result): ?>
        <h3>Halaman No 3</h3>
        <div class="result-box">
            <?php foreach ($data as $key => $value): ?>
                <p><strong><?php echo htmlspecialchars($key); ?> : </strong> <?php echo htmlspecialchars($value); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>

</html>