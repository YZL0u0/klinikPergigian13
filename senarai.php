<?php
include "header.php";
include "nav.php";
include "db_conn.php";
$customTranslations = [

    "S01" => [
        "ms" => "Konsultasi",
        "en" => "Consultation",
        "zh" => "牙科咨询"
    ],

    "S02" => [
        "ms" => "Pembersihan gigi (rutin)",
        "en" => "Routine Dental Cleaning",
        "zh" => "常规洗牙"
    ],

    "S03" => [
        "ms" => "Tampalan kecil",
        "en" => "Small Filling",
        "zh" => "小型补牙"
    ],

    "S04" => [
        "ms" => "Beberapa tampalan",
        "en" => "Multiple Fillings",
        "zh" => "多处补牙"
    ],

    "S05" => [
        "ms" => "Rawatan saluran akar",
        "en" => "Root Canal Treatment",
        "zh" => "根管治疗"
    ],

    "S06" => [
        "ms" => "Mahkota gigi",
        "en" => "Dental Crown",
        "zh" => "牙冠修复"
    ],

    "S07" => [
        "ms" => "Rawatan fluorida",
        "en" => "Fluoride Treatment",
        "zh" => "氟化物治疗"
    ],

    "S08" => [
        "ms" => "Pembersihan mendalam (per quadrant)",
        "en" => "Deep Cleaning (Per Quadrant)",
        "zh" => "分区深层洗牙"
    ],

    "S09" => [
        "ms" => "Pembersihan mendalam seluruh mulut",
        "en" => "Full Mouth Deep Cleaning",
        "zh" => "全口深层洗牙"
    ],

    "S10" => [
        "ms" => "Pemutihan gigi",
        "en" => "Teeth Whitening",
        "zh" => "牙齿美白"
    ],

    "S11" => [
        "ms" => "Pendakap gigi",
        "en" => "Dental Braces",
        "zh" => "牙齿矫正器"
    ],

    "S12" => [
        "ms" => "Gigi palsu",
        "en" => "Dentures",
        "zh" => "假牙"
    ],

    "S13" => [
        "ms" => "Cabut gigi (mudah)",
        "en" => "Simple Tooth Extraction",
        "zh" => "简单拔牙"
    ],

    "S14" => [
        "ms" => "Cabut gigi melalui pembedahan (gigi bongsu)",
        "en" => "Surgical Tooth Extraction (Wisdom Tooth)",
        "zh" => "手术拔牙（智齿）"
    ],

    "S15" => [
        "ms" => "Implan gigi",
        "en" => "Dental Implants",
        "zh" => "种植牙"
    ]

];
?>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lilita+One&family=Poppins:ital@1&display=swap" rel="stylesheet">
</head>
<style>
     .lilita-one-regular {
            font-family: "Lilita One", sans-serif;
            font-weight: 400;
            font-style: normal;
            letter-spacing: 0.01em;}
    body{
        background:var(--background);
    }
    main{
        max-width: 900px;
        margin: 20px auto;
        padding: 20px;
    }
    #tajuk{
        text-align: center;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        background-color: var(--background);
    }
    th, td{
        border: 1px solid #0087F6;
        padding: 7px;
    }
    th{
       background-color: var(--borang);
        color: var(--text);
        text-align: center;
    }
    td:nth-child(1){
        text-align: center;
    }
</style>

<main>
    <div id="tajuk" class="lilita-one-regular" style="font-size: 25px">Senarai Janji Temu</div><br><br>
    <form action="" method="post">
        <center><select name="kategori">
            <option>- Pilih Carian -</option>
            <option value="tarikh">Tarikh</option>
            <option value="servis">Servis</option>
        </select>
     :  <input type="text" name="carian">
        <input type="submit" value="Cari" name="cari">
</center>
    </form>
    <?php
    $sql= "SELECT 
            janjitemu.no_janjitemu,
            janjitemu.tarikh_temu,
            janjitemu.masa_temu,
            janjitemu.no_telefon,
            pesakit.nama_pesakit,
            GROUP_CONCAT(servis.harga_servis SEPARATOR '<br>') AS harga,
            GROUP_CONCAT(
                CONCAT(servis.kod_servis, '::', servis.nama_servis)
                ORDER BY servis.kod_servis
                SEPARATOR '|||'
            ) AS servis_items
          FROM janjitemu
          JOIN janjitemu_servis
                ON janjitemu.no_janjitemu = janjitemu_servis.no_janjitemu
          JOIN servis
                ON janjitemu_servis.kod_servis = servis.kod_servis
          JOIN pesakit
                ON janjitemu.no_telefon = pesakit.no_telefon";
    
    $conditions = [];
$params = [];

// 1. Hadkan rekod untuk pesakit yang sedang log masuk
if ($_SESSION['peranan'] == "pesakit") {

    $conditions[] = "janjitemu.no_telefon = ?";
    $params[] = $_SESSION['notel'];
}

// 2. Proses carian
if (isset($_POST['cari']) && !empty(trim($_POST['carian'] ?? ''))) {

    $carian = trim($_POST['carian']);

    // Carian berdasarkan tarikh
    if ($_POST['kategori'] == "tarikh") {

        $conditions[] = "janjitemu.tarikh_temu LIKE ?";
        $params[] = "%" . $carian . "%";

    }

    // Carian berdasarkan servis
    else if ($_POST['kategori'] == "servis") {

        // Cari nama servis dalam Bahasa Melayu
        $serviceConditions = ["servis.nama_servis LIKE ?"];
        $serviceParams = ["%" . $carian . "%"];

        // Semak perkataan dalam English dan Chinese
        $matchedCodes = [];

        foreach ($customTranslations as $kod => $bahasa) {

            foreach ($bahasa as $perkataan) {

                if (mb_stripos($perkataan, $carian) !== false) {

                    $matchedCodes[] = $kod;
                    break;

                }
            }
        }

        // Jika terjemahan dijumpai, cari menggunakan kod servis
        if (!empty($matchedCodes)) {

            $placeholders = implode(
                ",",
                array_fill(0, count($matchedCodes), "?")
            );

            $serviceConditions[] =
                "janjitemu_servis.kod_servis IN ($placeholders)";

            foreach ($matchedCodes as $kod) {
                $serviceParams[] = $kod;
            }
        }

        // Gabungkan semua syarat carian servis
        $conditions[] = "(" . implode(" OR ", $serviceConditions) . ")";

        $params = array_merge($params, $serviceParams);
    }
}

// 3. Gabungkan syarat WHERE
if (!empty($conditions)) {

    $sql .= " WHERE " . implode(" AND ", $conditions);

}

// 4. Susun rekod
$sql .= " GROUP BY janjitemu.no_janjitemu
          ORDER BY janjitemu.tarikh_temu";

// 5. Jalankan SQL menggunakan prepared statement
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_execute($stmt, $params);

$result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result)>0){
        ?>
        <br>
        <table>
            <tr>
                <th width='80'>No. Janji Temu</th>
                <th width='100'>Tarikh / Masa</th>
                <th width='250'>Servis</th>
                <th width='100'>Harga</th>

                <?php if ($_SESSION['peranan']=="admin"){
                    echo "<th>Nama Pesakit</th>";
                } ?>
                <th>Tindakan</th>
            </tr>
            <?php
                while ($row=mysqli_fetch_assoc($result)){
                    $no_janjitemu = "JT".str_pad($row['no_janjitemu'],3,"0",STR_PAD_LEFT);
                    ?>
                    <tr>
                        <td><?php echo $no_janjitemu; ?></td>
                        <td><?php echo $row['tarikh_temu']." ".$row['masa_temu']; ?></td>
                        <td>
                            <?php
                                $services = explode('|||', $row['servis_items']);
                                foreach ($services as $index => $service) {
                                $parts = explode('::', $service, 2);
                                $code = $parts[0];
                                $name = $parts[1] ?? '';
                                echo '<span class="service-name notranslate"
                                translate="no"
                                data-code="' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '"
                                data-original="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '">';
                                echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
                                echo '</span>';
                                if ($index < count($services) - 1) {
                                    echo '<br>';
                                }
                            }?>
                        </td>
                        <td><?php echo $row['harga'];?></td>

                        <?php
                        if ($_SESSION['peranan']=="admin"){
                            echo "<td><span class='notranslate' translate='no'>".$row['nama_pesakit']."</span></td>";
                        } ?>
                        <td style="text-align: center;">
                            <a href="padam.php?no=<?php echo $row['no_janjitemu']; ?>"
                            onclick="return confirmDelete();">
                            <img src='images/delete.png' width='23' height='23' title='Padam'>
                        </a>
                        </td>
                    </tr>
                    <?php } ?>
        </table>
        <p align="center"><button onclick="window.print()">Cetak</button></p>
        <?php 
    }
    else { echo "<center>Tiada rekod</center>";}
    ?>
</main>

<?php
include "footer.php";
mysqli_close($conn);
?>