<?php
session_start();
include "db_conn.php";

if (isset($_POST['btnLogA'])){
    $logid= $_POST ['id'];
    $pwdA= $_POST ['pwd'];
    if ($logid=="admin" && $pwdA=="131313"){
        $_SESSION['peranan']="admin";
        $_SESSION['login']=$logid;
        $_SESSION['nama']="Admin";
    echo '<script>
        const dropdown = document.querySelector(".gtranslate_wrapper select");
        const language = dropdown
            ? dropdown.value.split("|").pop()
            : (localStorage.getItem("selectedLanguage") || "ms");

        const messages = {
            ms: "Selamat datang Admin",
            en: "Welcome Admin",
            "zh-CN": "欢迎 Admin"
        };

        alert(messages[language] || messages.ms);
        window.location.href = "utama.php";
        </script>';
        exit();
    }
    else{
        echo '<script>
            const dropdown = document.querySelector(".gtranslate_wrapper select");
            const language = dropdown
                ? dropdown.value.split("|").pop()
                : (localStorage.getItem("selectedLanguage") || "ms");

            const messages = {
                ms: "LOGIN ID atau Kata Laluan SALAH!!",
                en: "INCORRECT LOGIN ID or Password!!",
                "zh-CN": "登入id或密码错误！！"
            };

            alert(messages[language] || messages.ms);
            window.location.href = "index.php";
        </script>';
         exit();
    }
}
elseif(isset($_POST['btnLog'])){
    $tel = $_POST['no_tel'];
    $sql = "SELECT * FROM pesakit WHERE no_telefon ='$tel'";
    $result=mysqli_query($conn,$sql) or die(mysqli_error($conn));
    if (mysqli_num_rows($result)==1){
        $data=mysqli_fetch_assoc($result);
        $_SESSION['peranan']="pesakit";
        $_SESSION['notel']=$data['no_telefon'];
        $_SESSION['nama']=$data['nama_pesakit'];
        echo '<script>
        const dropdown = document.querySelector(".gtranslate_wrapper select");
        const language = dropdown
            ? dropdown.value.split("|").pop()
            : (localStorage.getItem("selectedLanguage") || "ms");

        const name = ' . json_encode($_SESSION['nama']) . ';

        const messages = {
            ms: "Selamat datang " + name,
            en: "Welcome " + name,
            "zh-CN": "欢迎 " + name
        };

        alert(messages[language] || messages.ms);
        window.location.href = "utama.php";
        </script>';
        exit();
    }
    else{
        echo '<script>
            const dropdown = document.querySelector(".gtranslate_wrapper select");
            const language = dropdown
                ? dropdown.value.split("|").pop()
                : (localStorage.getItem("selectedLanguage") || "ms");

            const messages = {
                ms: "No Telefon SALAH!!",
                en: "Incorrect phone number!!",
                "zh-CN": "电话号码错误！！"
            };

            alert(messages[language] || messages.ms);
            window.location.href = "index.php";
        </script>';
    }
mysqli_close($conn);}
?>