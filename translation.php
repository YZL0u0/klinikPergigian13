<?php
function showAlert($ms, $en, $zh) {

    $messages = [
        "ms" => $ms,
        "en" => $en,
        "zh-CN" => $zh
    ];

    echo '<script>
        (function() {

            const messages = ' . json_encode($messages) . ';

            const dropdown = document.querySelector(
                ".gtranslate_wrapper select"
            );

            const language = dropdown
                ? dropdown.value.split("|").pop()
                : "ms";

            alert(messages[language] || messages.ms);

        })();
    </script>';
}
?>