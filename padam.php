<?php
include('session.php');
include('db_conn.php');

$no = $_GET["no"];

$mysql = "DELETE FROM janjitemu WHERE no_janjitemu = '$no'";

if (mysqli_query($conn,$mysql)){
    echo '<script>
        const dropdown = document.querySelector(".gtranslate_wrapper select");
        const language = dropdown
            ? dropdown.value.split("|").pop()
            : (localStorage.getItem("selectedLanguage") || "ms");

        const messages = {
            ms: "Janji temu berjaya dipadam!",
            en: "Appointment deleted successfully!",
            "zh-CN": "预约已成功删除！"
        };

        alert(messages[language] || messages.ms);
        window.location.href = "senarai.php";
    </script>';
}else {
    echo '<script>
        const dropdown = document.querySelector(".gtranslate_wrapper select");
        const language = dropdown
            ? dropdown.value.split("|").pop()
            : (localStorage.getItem("selectedLanguage") || "ms");

        const messages = {
            ms: "Ralat : ",
            en: "Error : ",
            "zh-CN": "错误："
        };

        const errorMessage = ' . json_encode(mysqli_error($conn)) . ';

        alert((messages[language] || messages.ms) + errorMessage);
    </script>';
}

mysqli_close($conn);
?>