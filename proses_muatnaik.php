<?php
include "session.php";
include "db_conn.php";

$file= $_FILES["file_txt"]["tmp_name"];

$ext= strtolower(pathinfo($_FILES["file_txt"]["name"],PATHINFO_EXTENSION));

if ($ext=="txt"){
    $file_open=fopen($file,"r");
    while(($data= fgetcsv($file_open,1000,","))!==FALSE){
        $kod=$data[0];
        $nama=$data[1];
        $harga=$data[2];

        $semak="SELECT *FROM servis WHERE kod_servis='$kod'";
        $result=mysqli_query($conn,$semak);

        if(mysqli_num_rows($result)==1){
            fclose($file_open);
            echo '<script>
            const dropdown = document.querySelector(".gtranslate_wrapper select");
            const language = dropdown
                ? dropdown.value.split("|").pop()
                : (localStorage.getItem("selectedLanguage") || "ms");

            const messages = {
                ms: "Kod servis '.$kod.' sudah wujud!",
                en: "Service code '.$kod.' already exists!",
                "zh-CN": "服务代码 '.$kod.' 已经存在！"
            };

            alert(messages[language] || messages.ms);
            window.location = "servis.php";
        </script>';
            exit();
        }
        $sql="INSERT INTO servis
                (kod_servis, nama_servis, harga_servis) VALUES
                ('$kod','$nama','$harga')";
                mysqli_query($conn,$sql);
    }
    fclose($file_open);
    echo '<script>
        const dropdown = document.querySelector(".gtranslate_wrapper select");
        const language = dropdown
            ? dropdown.value.split("|").pop()
            : (localStorage.getItem("selectedLanguage") || "ms");

        const messages = {
            ms: "Servis baharu berjaya disimpan!",
            en: "New service successfully saved!",
            "zh-CN": "新服务已成功保存！"
        };

        alert(messages[language] || messages.ms);
        window.location = "servis.php";
    </script>';
}
else{
echo '<script>
    const dropdown = document.querySelector(".gtranslate_wrapper select");
    const language = dropdown
        ? dropdown.value.split("|").pop()
        : (localStorage.getItem("selectedLanguage") || "ms");

    const messages = {
        ms: "Pilih fail .txt sahaja",
        en: "Please select .txt files only.",
        "zh-CN": "请只选择 .txt 文件。"
    };

    alert(messages[language] || messages.ms);
    window.location = "servis.php";
</script>';}
mysqli_close($conn);
?>