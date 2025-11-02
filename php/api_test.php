<!-- <?php
// api_test.php
$apiKey = 'YOUR_API_KEY_HERE'; // Replace with your actual API key
$url = 'URL_HERE'; // Replace with actual endpoint

$data = [
    'prompt' => 'Explain digital marketing',
    'max_tokens' => 50
];

$options = [
    'http' => [
        'header'  => "Content-Type: application/json\r\nAuthorization: Bearer $apiKey\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    ],
];

$context  = stream_context_create($options);
$response = file_get_contents($url, false, $context);

if ($response === FALSE) {
    echo "Error connecting to Gemini API.";
} else {
    echo "Response: " . $response;
}
?> -->

<?php
// Define the API endpoint and API key
$endpoint = "URL_HERE"; // Replace with actual endpoint
$apiKey = "API_KEY_HERE"; // Replace with your actual API key

// Define the request payload (JSON data)
$data = [
    "contents" => [
        [
            "parts" => [
                [
                    "text" => "Explain quantum computing in simple terms."
                ]
            ]
        ]
    ]
];

// Set up the options for the POST request
$options = [
    "http" => [
        "header" => "Content-Type: application/json",
        "method" => "POST",
        "content" => json_encode($data),
    ],
];

// Append the API key to the endpoint URL
$urlWithKey = $endpoint . "?key=" . $apiKey;

// Create a stream context for the request
$context = stream_context_create($options);

// Fetch data from the API
$response = @file_get_contents($urlWithKey, false, $context);

if ($response === FALSE) {
    // Handle connection errors
    error_log("Error connecting to Gemini API: $urlWithKey");
    echo "Error connecting to Gemini API.";
} else {
    // Decode the JSON response
    $responseData = json_decode($response, true);

    if (json_last_error() === JSON_ERROR_NONE) {
        // Display the API response in a readable format
        echo "<pre>";
        print_r($responseData);
        echo "</pre>";
    } else {
        // Handle JSON decoding errors
        error_log("Error decoding API response: " . json_last_error_msg());
        echo "Error decoding API response.";
    }
}
?>