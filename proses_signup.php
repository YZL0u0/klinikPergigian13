<?php
include "db_conn.php";

$noTel= $_POST ['no_tel'];
$namaP= $_POST ['nama'];

$semak = "SELECT no_telefon FROM pesakit 
           WHERE no_telefon ='$noTel'";
$result= mysqli_query($conn,$semak) or die(mysqli_connect_error());

if (mysqli_num_rows($result)==1){
    echo '<script>
        const dropdown = document.querySelector(".gtranslate_wrapper select");
        const language = dropdown
            ? dropdown.value.split("|").pop()
            : (localStorage.getItem("selectedLanguage") || "ms");

        const messages = {
            ms: "Akaun anda telah didaftarkan!!",
            en: "Your account has been registered!",
            "zh-CN": "您的账号已注册！"
        };

        alert(messages[language] || messages.ms);
        window.location.href = "index.php";
    </script>';
}
else{
    $mysql = "INSERT INTO pesakit
              (no_telefon, nama_pesakit) VALUES
              ('$noTel', '$namaP') ";
    if (mysqli_query($conn,$mysql)){
        echo '<script>
            const dropdown = document.querySelector(".gtranslate_wrapper select");
            const language = dropdown
                ? dropdown.value.split("|").pop()
                : (localStorage.getItem("selectedLanguage") || "ms");

            const messages = {
                ms: "Berjaya Daftar Akaun Baharu!!",
                en: "New account registered successfully!!",
                "zh-CN": "新账号注册成功！！"
            };

            alert(messages[language] || messages.ms);
            window.location.href = "index.php";
        </script>';
        }else {
            echo '<script>
                const dropdown = document.querySelector(".gtranslate_wrapper select");
                const language = dropdown
                    ? dropdown.value.split("|").pop()
                    :  (localStorage.getItem("selectedLanguage") || "ms");

                const messages = {
                    ms: "Ralat : ",
                    en: "Error : ",
                    "zh-CN": "错误："
                };

                const errorMessage = ' . json_encode(mysqli_error($conn)) . ';

                    alert((messages[language] || messages.ms) + errorMessage);
            </script>';
        }
}
mysqli_close($conn);
?>