<?php
include "header.php";
include "nav.php";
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
        font: 16px "Segoe UI";
        background: var(--background);
    }
    #borang{
        width: 520px;
        padding: 35px 40px;
        background: var(--borang);
        border-radius: 15px;
        margin: 40px auto;
        box-shadow: 0 10px 25px rgba (0,0,0,0.08);
    }
    h2{
        color: var(--text);
        text-align: center;
    }
    table{
        margin: auto;
    }
    td{
        padding: 10px;
        color: var(--text);
    }
    input [type=text], input[type=number]{
        width: 250px;
        padding: 5px;
        background-color: white;
        border-radius: 5px;
    }
    input [type=submit]{
        padding: 12px 35px;
        background: #367FC4;
        color: white;
        border: 0;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
    }
</style>
<body>
    <div id="borang">
        <h2 class="lilita-one-regular">Borang Tambah Servis</h2>
        <form action="proses_servis.php" method="post">
            <table>
                <tr>
                    <td class="bil-header notranslate"
                    translate="no"
                    data-ms="Kod"
                    data-en="Service Code"
                    data-zh="服务代码">Kod</td>
                    <td>:</td>
                    <td><input type="text" name="kod" required></td>
                </tr>
                <tr>
                    <td class="bil-header notranslate"
                    translate="no"
                    data-ms="Nama"
                    data-en="Service Name"
                    data-zh="服务名称">Nama</td>
                    <td>:</td>
                    <td><input type="text" name="nama" required></td>
                </tr>
                <tr>
                    <td>Harga (RM)</td>
                    <td>:</td>
                    <td><input type="text" name="harga" required></td>
                </tr>
                <tr>
                    <td colspan="3" align="center">
                    <input type="submit"
                    class="notranslate"
                    translate="no"
                    data-ms="SIMPAN"
                    data-en="SAVE"
                    data-zh="保存"
                    value="SIMPAN">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
<?php include "footer.php"; ?>