<?php
session_start();
session_unset();
session_destroy();

echo '<script>
    const dropdown = document.querySelector(
        ".gtranslate_wrapper select"
    );

    const language = dropdown
        ? dropdown.value.split("|").pop()
        : (localStorage.getItem("selectedLanguage") || "ms");

    const messages = {
        ms: "Anda telah berjaya log keluar.",
        en: "You have successfully logged out.",
        "zh-CN": "您已成功登出。"
    };

    alert(messages[language] || messages.ms);

    window.location.href = "index.php";
</script>';
exit();
?>
