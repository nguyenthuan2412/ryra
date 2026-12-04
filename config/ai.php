<?php

use Ryra\Core\AI\Drivers\OpenAIDriver;

return [

    /*
    |--------------------------------------------------------------------------
    | Nhà cung cấp AI mặc định
    |--------------------------------------------------------------------------
    |
    | Tên driver dùng khi gọi AI::chat() không truyền tham số.
    | Có sẵn: claude, openai, gemini, deepseek, custom.
    |
    */

    'default' => env('AI_DRIVER', 'claude'),

    'drivers' => [
        'claude' => [
            'api_key' => env('ANTHROPIC_API_KEY', ''),
            'base_url' => env('ANTHROPIC_BASE_URL', 'https://api.anthropic.com/v1'),
            'model' => env('AI_MODEL', 'claude-opus-5-5'),
            // Gọi không streaming: giữ max_tokens ~16k để không bị timeout HTTP.
            'max_tokens' => (int) env('AI_MAX_TOKENS', 16000),
            // Claude Opus 5.5 mặc định effort = medium, đặt rõ để dễ điều chỉnh.
            'effort' => env('AI_EFFORT', 'medium'),
            'timeout' => (float) env('AI_TIMEOUT', 300),
            'connect_timeout' => 10,
            'retries' => 2,
            // Bật fallback phía server khi model từ chối (stop_reason = refusal).
            'beta' => ['server-side-fallback-2026-07-01'],
        ],

        'openai' => [
            'api_key' => env('OPENAI_API_KEY', ''),
            'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
            'model' => env('OPENAI_MODEL', 'gpt-5'),
            'max_tokens' => (int) env('AI_MAX_TOKENS', 16000),
            'timeout' => (float) env('AI_TIMEOUT', 300),
            'retries' => 2,
        ],

        'gemini' => [
            'api_key' => env('GEMINI_API_KEY', ''),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
            'model' => env('GEMINI_MODEL', 'gemini-2.5-pro'),
            'max_tokens' => (int) env('AI_MAX_TOKENS', 16000),
            'timeout' => (float) env('AI_TIMEOUT', 300),
            'retries' => 2,
        ],

        // DeepSeek dùng API tương thích OpenAI nên chạy qua OpenAIDriver.
        // Không đặt max_tokens ở đây vì driver gửi `max_completion_tokens`,
        // builder tự gửi `max_tokens` cho các provider kiểu cũ (xem config/builder.php).
        'deepseek' => [
            'driver' => OpenAIDriver::class,
            'api_key' => env('DEEPSEEK_API_KEY', ''),
            'base_url' => env('DEEPSEEK_BASE_URL', 'https://api.deepseek.com/v1'),
            'model' => env('DEEPSEEK_MODEL', 'deepseek-flash'),
            'timeout' => (float) env('AI_TIMEOUT', 300),
            'retries' => 2,
        ],

        // Bất kỳ dịch vụ nào có API tương thích OpenAI: OpenRouter, Groq, Together,
        // Mistral, Qwen (DashScope), xAI, Ollama/LM Studio chạy local...
        'custom' => [
            'driver' => OpenAIDriver::class,
            'api_key' => env('CUSTOM_AI_API_KEY', ''),
            'base_url' => env('CUSTOM_AI_BASE_URL', ''),
            'model' => '',
            'timeout' => (float) env('AI_TIMEOUT', 300),
            'retries' => 2,
        ],
    ],
];
