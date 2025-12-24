<?php

namespace Botble\VoiceSearch\Http\Requests;

use Botble\Support\Http\Requests\Request;

class ChatGPTRequest extends Request
{
    public function rules(): array
    {
        return [
            'prompt' => ['required', 'string', 'max:500'], // System prompt
            'userInput' => ['required', 'string', 'max:1000'], // User's query
        ];
    }

    public function authorize(): bool
    {
        // You can add permission checks if needed
        return true;
    }
}
