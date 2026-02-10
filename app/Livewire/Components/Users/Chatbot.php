<?php
namespace App\Livewire\Components\Users;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class Chatbot extends Component
{
    public $message = '';
    public $chat = [];
    public $messages = [];

    public function mount()
    {
        $this->messages[] = [
            'role' => 'system',
            'content' => 'You are a helpful assistant for brain anatomy (Vraintomy UDINUS).'
        ];
    }

    public function send()
    {
        try {
            $messages = [];

            $messages[] = [
                'role' => 'system',
                'content' => env('LOG_AI', 'Default log AI')
            ];

            foreach ($this->chat as $entry) {
                $messages[] = ['role' => 'user', 'content' => $entry['user']];
                $messages[] = ['role' => 'assistant', 'content' => $entry['bot']];
            }

            $messages[] = ['role' => 'user', 'content' => $this->message];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . env('AI_KEY'),
                'Content-Type' => 'application/json',
            ])->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => 'llama-3.3-70b-versatile',
                        'messages' => $messages,
                    ]);

            $data = $response->json();
            $reply = (isset($data['error']) || empty($data['choices']))
                ? 'Ai Assistan Vraitomy sedang dalam perbaikan'
                : ($data['choices'][0]['message']['content'] ?? 'No reply');

            $this->chat[] = [
                'user' => $this->message,
                'bot' => $reply,
            ];

            $this->reset('message');

        } catch (\Exception $e) {
            logger($e->getMessage());

            $this->chat[] = [
                'user' => $this->message,
                'bot' => 'Ai Assistan Vraitomy sedang dalam perbaikan',
            ];

            $this->reset('message');
        }
    }

    public function refreshChat()
    {
        $this->chat = $this->chat;
    }

    public function render()
    {
        return view('livewire.components.users.chatbot');
    }
}