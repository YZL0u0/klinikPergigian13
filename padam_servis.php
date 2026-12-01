<?php
include "session.php";
include "db_conn.php";

$kod = $_GET["kod"];

$sql= "DELETE FROM servis WHERE kod_servis='$kod'";
if (mysqli_query($conn,$sql)){
    $sql="DELETE FROM janjitemu WHERE no_janjitemu 
            NOT IN (SELECT no_janjitemu FROM janjitemu_servis)";
    mysqli_query ($conn, $sql);

        echo '<script>
        const dropdown = document.querySelector(
                ".gtranslate_wrapper select"
        );

        const language = dropdown
                ? dropdown.value.split("|").pop()
                : (localStorage.getItem("selectedLanguage") || "ms");

        const messages = {
                ms: "Servis berjaya dipadam!",
                en: "Service deleted successfully!",
                "zh-CN": "服务已成功删除！"
        };

        alert(messages[language] || messages.ms);

        window.location.href = "servis.php";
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