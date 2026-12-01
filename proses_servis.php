<?php
include "session.php";
include "db_conn.php";
$kod= $_POST['kod'];
$nama= $_POST['nama'];
$harga= $_POST['harga'];

$semak= "SELECT * FROM servis WHERE kod_servis ='$kod'";
$data= mysqli_query($conn,$semak);

if (mysqli_num_rows($data)==1){
echo '<script>
    const dropdown = document.querySelector(
        ".gtranslate_wrapper select"
    );

    const language = dropdown
        ? dropdown.value.split("|").pop()
        : (localStorage.getItem("selectedLanguage") || "ms");

    const messages = {
        ms: "Kod servis sudah wujud.",
        en: "Service code already exists.",
        "zh-CN": "服务编号已存在。"
    };

    alert(messages[language] || messages.ms);

    window.location = "borang_servis.php";
</script>';
}else{
    $sql ="INSERT INTO servis
    (kod_servis, nama_servis, harga_servis) VALUES
    ('$kod', '$nama','$harga')";
    mysqli_query($conn,$sql);

    echo '<script>
    const dropdown = document.querySelector(
        ".gtranslate_wrapper select"
    );

    const language = dropdown
        ? dropdown.value.split("|").pop()
        : (localStorage.getItem("selectedLanguage") || "ms");

    const messages = {
        ms: "Servis baharu berjaya disimpan.",
        en: "New service successfully saved!",
        "zh-CN": "新服务已成功保存！"
    };

    alert(messages[language] || messages.ms);

    window.location = "servis.php";
</script>';
}

mysqli_close($conn);
?>