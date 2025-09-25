<?php
    if (isset($_POST['lat']) && isset($_POST['lon'])) {
        $lat = $_POST['lat'];
        $lon = $_POST['lon'];
        $apiKey = "0043c1ec2735faa4b5ed16fc3406fb2d"; // 👉 Reemplaza con tu API Key de OpenWeatherMap

        // URL del servicio
        $url = "https://api.openweathermap.org/data/2.5/weather?lat={$lat}&lon={$lon}&appid={$apiKey}&units=metric&lang=es";

        // Inicializar cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        if ($response) {
            $data = json_decode($response, true);

            if (isset($data['main'])) {
                echo "<h2>Resultados:</h2>";
                echo "<p><strong>Ciudad:</strong> " . $data['name'] . " (" . $data['sys']['country'] . ")</p>";
                echo "<p><strong>Clima:</strong> " . $data['weather'][0]['description'] . "</p>";
                echo "<p><strong>Temperatura:</strong> " . $data['main']['temp'] . " °C</p>";
                echo "<p><strong>Sensación térmica:</strong> " . $data['main']['feels_like'] . " °C</p>";
                echo "<p><strong>Humedad:</strong> " . $data['main']['humidity'] . " %</p>";
                echo "<p><strong>Viento:</strong> " . $data['wind']['speed'] . " m/s</p>";
            } else {
                echo "<p style='color:red;'>No se encontraron datos válidos.</p>";
            }
        } else {
            echo "<p style='color:red;'>Error al conectar con la API.</p>";
        }
    }
    ?>