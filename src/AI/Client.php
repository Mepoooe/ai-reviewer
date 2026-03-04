<?php
namespace MVP\AI;

use GuzzleHttp\Client as HttpClient;

class Client
{
    private HttpClient $http;

    public function __construct()
    {
        $this->http = new HttpClient([
            'base_uri' => $_ENV['AI_API_BASE_URI'] ?? 'https://api.example.com',
            'timeout'  => 10,
        ]);
    }

    public function sendPrompt(string $prompt): array
    {
        $response = $this->http->post('/generate', [
            'json' => ['prompt' => $prompt]
        ]);

        $data = json_decode((string)$response->getBody(), true);

        return $data;
    }
}