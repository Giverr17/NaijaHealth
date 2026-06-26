<?php

namespace App\Livewire\Dashboard;

use Livewire\Attributes\Layout;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Enums\Provider;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;

#[Layout('layouts.app')]
class Chatbot extends Component
{
    public string $message  = '';
    public array  $history  = [];
    public bool   $thinking = false;

    public function mount(): void
    {
        $session = Auth::user()
            ->chatbotSessions()
            ->latest()
            ->first();

        if ($session) {
            $this->history = $session->messages ?? [];
        }
    }

    public function sendMessage(): void
    {
        $this->validate(['message' => 'required|min:2|max:1000']);

        $userText      = trim($this->message);
        $this->message = '';
        $this->thinking = true;

        // Add user message immediately
        $this->history[] = [
            'role'       => 'user',
            'message'    => $userText,
            'created_at' => now()->toISOString(),
        ];

        $this->dispatch('scroll-bottom');

        // Save this so it's committed to the session
        $this->saveSession();

        // Dispatch trigger to get response in next request
        $this->dispatch('generate-response');
    }

    #[On('generate-response')]
    public function generateResponse(): void
    {
        // Prevent PHP execution timeout during LLM streaming
        @set_time_limit(120);

        $this->thinking = true;

        // Language for system prompt
        $lang     = session('language', 'en');
        $langName = match($lang) {
            'yo'  => 'Yoruba',
            'ha'  => 'Hausa',
            'ig'  => 'Igbo',
            'pcm' => 'Nigerian Pidgin English',
            default => 'English',
        };

        // Build message history for context (last 10 only)
        $prismMessages = [];
        $recent = array_slice($this->history, -10);

        foreach ($recent as $msg) {
            if ($msg['role'] === 'user') {
                $prismMessages[] = new UserMessage($msg['message']);
            } else {
                $prismMessages[] = new AssistantMessage($msg['message']);
            }
        }

        $systemPrompt = "You are NaijaHealth AI — a warm, knowledgeable, and 
            culturally aware health assistant built for Nigerian communities.
            
            YOUR ROLE:
            - Help users understand their symptoms clearly and simply
            - Provide general health education and guidance
            - Recommend when to see a doctor or visit a hospital
            - Help users navigate NaijaHealth (book appointments, request consultations)
            
            STRICT RULES:
            - NEVER give a definitive medical diagnosis
            - For emergencies (chest pain, difficulty breathing, seizures, 
              severe bleeding, unconsciousness) — IMMEDIATELY tell the user 
              to go to the nearest hospital or call emergency services
            - Always recommend professional consultation for serious concerns
            - Be empathetic, concise, and easy to understand
            - Respond ONLY in {$langName}
            - Keep responses focused — no unnecessary long paragraphs
            
            NIGERIAN HEALTH CONTEXT you understand well:
            Malaria, Typhoid, Hypertension, Diabetes, Sickle cell disease,
            Maternal and child health, Tuberculosis, Cholera, Meningitis,
            Common traditional remedies and when they are safe or unsafe.
            
            Format your response clearly. Use line breaks between points.
            Never use markdown headers. Keep it conversational.";

        $streamedText = '';

        try {
            // Stream response word by word using Prism streaming
            $stream = Prism::text()
                ->using(Provider::Gemini, 'gemini-3.5-flash')
                ->withSystemPrompt($systemPrompt)
                ->withMessages($prismMessages)
                ->asStream();

            // Add empty AI message placeholder first
            $this->history[] = [
                'role'       => 'assistant',
                'message'    => '',
                'created_at' => now()->toISOString(),
            ];

            $lastIndex = count($this->history) - 1;

            // Stream each chunk to the browser using Livewire stream()
            foreach ($stream as $event) {
                if ($event instanceof \Prism\Prism\Streaming\Events\TextDeltaEvent) {
                    $streamedText .= $event->delta;

                    // Update the last message in history with accumulated text
                    $this->history[$lastIndex]['message'] = $streamedText;

                    // Stream the chunk to the browser — 
                    // this updates the UI in real time without full re-render
                    $this->stream(
                        to:      'streaming-response',
                        content: $event->delta,
                    );
                }
            }

        } catch (\Exception $e) {
            $streamedText = "I am having trouble connecting right now. 
                Please try again in a moment. If this is a medical emergency, 
                please visit your nearest hospital immediately.";

            $this->history[] = [
                'role'       => 'assistant',
                'message'    => $streamedText,
                'created_at' => now()->toISOString(),
            ];
        }

        $this->thinking = false;

        // Save full history to database
        $this->saveSession();

        // Scroll to bottom after stream completes
        $this->dispatch('stream-done');
        $this->dispatch('scroll-bottom');
    }

    public function clearHistory(): void
    {
        $this->history = [];

        Auth::user()->chatbotSessions()->delete();

        $this->dispatch('scroll-bottom');
    }

    public function usePrompt(string $prompt): void
    {
        $this->message = $prompt;
        $this->sendMessage();
    }

    private function saveSession(): void
    {
        $session = Auth::user()
            ->chatbotSessions()
            ->firstOrNew([]);

        $session->messages = $this->history;
        $session->save();
    }

    public function render()
    {
        return view('livewire.dashboard.chatbot');
    }
}