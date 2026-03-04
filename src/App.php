<?php

namespace MVP;

use MVP\AI\Client;

class App
{
    public function run()
    {
        $ai = new Client();

        $prompt = "Hello AI, provide analysis";
        $response = $ai->sendPrompt($prompt);
    }
}