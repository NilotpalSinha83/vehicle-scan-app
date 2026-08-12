<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class OpenAIVisionService
{
    protected string $apiKey;
    protected string $model = 'gpt-4o';

    public function __construct()
    {
        $this->apiKey = config('services.openai.key');
    }

    public function extractGreenBoxedPlate(
        string $imagePath,
        string $detail = 'high'
    ): array {

        // If image is stored on public disk
        $image = Storage::disk('public')->get($imagePath);

        $imageData = base64_encode($image);

        $mime = Storage::disk('public')->mimeType($imagePath);

        $prompt = <<<'PROMPT'
This is a CCTV/ANPR image.

Exactly ONE vehicle is highlighted with a GREEN rectangular
bounding box.

Identify ONLY the vehicle inside the green bounding box.

Read the physical number plate of that vehicle.

Ignore all other vehicles and their number plates.

Also read the overlay information at the top of the image.

Return ONLY valid JSON:

{
    "plate_number": "",
    "vehicle_type": "",
    "confidence": "",
    "captured_at": "",
    "address": "",
    "speed": ""
}

Rules:

1. plate_number must come ONLY from the physical number plate
   of the vehicle inside the green box.

2. Do NOT use the "Plate:" value from the overlay as the
   plate_number.

3. If the physical plate cannot be read, return null
   for plate_number.

4. confidence must be one of:
   "high", "medium", "low".

5. Read captured_at, address and speed from the image overlay.

6. Do not include any explanation outside the JSON.
PROMPT;

        $response = Http::withToken($this->apiKey)
            ->timeout(60)
            ->post(
                'https://api.openai.com/v1/chat/completions',
                [
                    'model' => $this->model,

                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => [
                                [
                                    'type' => 'text',
                                    'text' => $prompt,
                                ],
                                [
                                    'type' => 'image_url',
                                    'image_url' => [
                                        'url' => "data:{$mime};base64,{$imageData}",
                                        'detail' => $detail,
                                    ],
                                ],
                            ],
                        ],
                    ],

                    'max_tokens' => 300,

                    'response_format' => [
                        'type' => 'json_object',
                    ],
                ]
            );

        if ($response->failed()) {
            throw new \RuntimeException(
                'OpenAI API error: ' . $response->body()
            );
        }

        $content = $response->json(
            'choices.0.message.content'
        );

        $data = json_decode($content, true);

        if (!is_array($data)) {
            throw new \RuntimeException(
                'Invalid JSON returned by OpenAI'
            );
        }

        // Normalize plate number
        if (!empty($data['plate_number'])) {
            $data['plate_number'] = strtoupper(
                preg_replace(
                    '/[^A-Z0-9]/',
                    '',
                    $data['plate_number']
                )
            );
        }

        return [
            'parsed' => $data,
            'raw' => $response->json(),
        ];
    }
}