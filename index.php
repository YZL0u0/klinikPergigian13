<html>
    <head>
        <title>.:::Klinik Pergigian 13:::.</title>
        <style>
            *{
                box-sizing: border-box;
                margin: 0; padding: 0;
            }
            body{
                font-family: Georgia, sans-serif;
                background: url('images/img_latar.png')center/cover;
            }
            #main-container{
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            #teks-tajuk{
                font-size: 32px;
                margin: 5px 0 30px;
            }
            #teks-log{
                font-size: 30px;
                font-family: Tw Cen MT Condensed;
                text-align: center;
                margin: -10px 0 30px;
            }
            #kotak-login{
                width: 100%;
                max-width: 480px;
                border-radius: 20px;
                padding: 35px; 
                box-shadow: 0 10px 25px rgba (0,0,0,0.08);
                text-align: center;
            }
            #kotak-input{
                margin-bottom: 25px;
            }
            #kotak-input input{
                width: 80%;
                padding: 15px;
                border: solid #e0e0e0;
                border-radius: 10px;
                font-size: 16px;
                outline: none;
            }
            #btn-admin{
                position: absolute;
                top: 20px;
                right: 20px;
            }
            .btn{
                width: 80%;
                padding: 14px;
                border-radius: 10px;
                font: bold 13px Ariel;
                cursor: pointer;
                margin-bottom: 5px;
                border: 0;
            }
            .btn-login{
                background-color: #54CBB9;
                color: white;
            }
            .btn-signup{
                background-color: white;
                color: #54CBB9;
                border: 2px solid #54CBB9;
            }
            .gtranslate_wrapper {
                position: absolute;
                top: 25px;
                right: 90px;
                z-index: 1000;
            }
            .gtranslate_wrapper select {
                background: rgba(22, 242, 253, 0.44);
                color: #101C2B;
                border: 1px solid rgba(227, 244, 255, 0.33);
                border-radius: 8px;
                padding: 8px 14px;
                cursor: pointer;
                font-size: 13px;
                box-sizing: border-box;
            }
            .gtranslate_wrapper select option {
                background-color: rgba(22, 242, 253, 0.44);
                color: #101C2B;
            }

/* Currently selected language */
            .gtranslate_wrapper select option:checked {
                background-color: #51C8B5;
                color: white;
            }
        </style>
    </head>
    <body>
        <div class="gtranslate_wrapper"></div>
        <div id="main-container">
            <a href="log_admin.php" id ="btn-admin">
                <img src="images/admin.png" width="50" 
                height ="57" title="Log Masuk Admin">
            </a>
            <img src="images/Logo.png" width="300" height="200">
            <h2 id="teks-tajuk">Sistem Janji Temu</h2>
            <div id="kotak-login">
                <h3 id="teks-log">Log Masuk Pelanggan</h3>
                <form action="proses_login.php" method="POST">
                    <div id="kotak-input">
                        <input type="tel" name="no_tel" 
                        placeholder="No Telefon (012-XXXXXXX)" 
                        pattern="[0-9]{3}-[0-9]{7,8}" 
                        title="012-3456789 atau 012-34567890" required>
                    </div>
                    <button type="submit" name="btnLog" 
                    class="btn btn-login">LOG MASUK</button>
                </form>
                <a href="borang_signup.php">
                    <button type="button" class="btn btn-signup">
                        DAFTAR SEKARANG</button>
                </a>
            </div>         
        </div>
        <?php
        include "footer.php";
        ?>
    </body>
    <script>
    
    window.gtranslateSettings = {
        "default_language": "ms",
        "languages": ["ms", "en","zh-CN"],
        "wrapper_selector": ".gtranslate_wrapper"
    }
    </script>
    <script src="https://cdn.gtranslate.net/widgets/latest/dropdown.js"
    defer></script>
    <script>

// Save selected language
document.addEventListener("change", function(event) {

    if (event.target.matches(".gtranslate_wrapper select")) {

        const language = event.target.value.split("|").pop();

        localStorage.setItem("selectedLanguage", language);

    }

});

</script>
</html>
