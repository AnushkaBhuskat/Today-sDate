<!DOCTYPE html>
<html>
<head>
    <title>Digital Clock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 100px;
            background-color: #f4f4f4;
        }
        #clock {
            font-size: 50px;
            color: white;
            font-weight: bold;
            padding: 20px;
            background: black;
            display: inline-block;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
        }
    </style>
</head>
<body>

    <h2>Server Time Digital Clock</h2>
    <div id="clock">
        <?php
            date_default_timezone_set("Asia/Kolkata"); // Set server timezone
            echo date("H:i:s"); // Display current server time
        ?>
    </div>

    <script>
        function updateClock() {
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "server_time.php", true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("clock").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
        setInterval(updateClock, 1000); // Update every second
    </script>

</body>
</html>