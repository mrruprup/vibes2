<?php
require 'secrets.php'; // include secrets class

// get the API key from Secrets class
$apiKey = Secrets::OPENWEATHER_API_KEY;

// validate city input since city is a value that is used in the api call, it could be compromised
//trimmed so nothing can be added
$city = isset($_POST['city']) ? trim($_POST['city']) : '';
if (!$city) {
    // prevent empty input
    echo json_encode(["error" => "City is required"]);
    exit;
}

// whitelist city input only letters, spaces, apostrophes, periods, and hyphens allowed
// this prevents injection and ensures only valid city names are passed to the API
if (!preg_match("/^[a-zA-Z\s\.'-]+$/", $city)) {
    echo json_encode(["error" => "Invalid city format"]);
    exit;
}

// encode city for URL to prevent issues with spaces or special characters
$city = urlencode($city);

// build API URL for Fahrenheit temperature
$url = "https://api.openweathermap.org/data/2.5/weather?q={$city}&units=imperial&appid={$apiKey}";

// in a try catch block to handle any errors that may occur during the API request
try {
    // initialize cURL for API request (used to communicate with API and fetch weather data)
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    // catch any cURL errors to prevent app from crashing
    if (curl_errno($ch)) {
        throw new Exception("cURL error: " . curl_error($ch));
    }

    curl_close($ch);

    // decode JSON response from API
    $data = json_decode($response, true);

    // verify data returned from API call
    // status code 200 means the request was successful and the city was found
    if (!isset($data['cod']) || $data['cod'] != 200) {
        echo json_encode(["error" => "City not found"]);
        exit;
    }

    // Sanitize the API data
    // Added this function to ensure even if API returns malicious content,
    // only letters, spaces, apostrophes, periods, and hyphens are allowed
    function sanitize_string($str) {
        return preg_replace("/[^\p{L}\s\.'-]/u", '', $str);
    }
    // Extract and sanitize relevant weather information from API response
    $cityName = isset($data['name']) ? sanitize_string($data['name']) : '';
    //ensures temperature is numeric before using it, if not it will be set to an empty string
    $temperature = isset($data['main']['temp']) && is_numeric($data['main']['temp']) ? $data['main']['temp'] : '';
    // ensures description is a string and sanitized to prevent any malicious content from being displayed
    $description = isset($data['weather'][0]['description']) ? sanitize_string($data['weather'][0]['description']) : '';

    // return formatted weather info as JSON
    echo json_encode([
        "cityName" => $cityName,
        "temperature" => "🌡️ Temperature: {$temperature}°F",
        "description" => "☁️ Condition: {$description}"
    ]);

} catch (Exception $error) {
    // catches any errors during the API request and prevents the application from crashing
    echo json_encode(["error" => "Error fetching weather data"]);
}
?>