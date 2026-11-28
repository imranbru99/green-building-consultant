<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        0 => [
            'q' => 'green building strategy charrette performance goals',
            'a' => 'A green building strategy charrette aligns owners and design teams on energy, water, materials, and health targets with budget realism. Call (503) 555-0167 to schedule.',
        ],
        1 => [
            'q' => 'materials selection embodied carbon red list toxicity',
            'a' => 'We review finishes and envelope products for embodied carbon, chemistry, and PNW availability so specs are both greener and buildable.',
        ],
        2 => [
            'q' => 'net zero electrification renewables load reduction',
            'a' => 'Net-zero pathways start with load reduction, then electrification and right-sized renewables. CanopyForge sequences steps for Oregon climates and utility contexts.',
        ],
        3 => [
            'q' => 'indoor air quality ventilation filtration school multifamily',
            'a' => 'IAQ advisory covers ventilation, filtration, and finish chemistry — especially valuable for schools and multifamily where occupancy density is high.',
        ],
        4 => [
            'q' => 'water efficiency fixtures reuse landscape rain',
            'a' => 'Water efficiency planning balances fixtures, reuse concepts, and landscaping with Portland-area rainfall and codes.',
        ],
        5 => [
            'q' => 'living building challenge petal documentation gap',
            'a' => 'Living Building prep includes gap analysis, petal roadmaps, and documentation coaching so ambitious teams know the real lift.',
        ],
        6 => [
            'q' => 'schedule quote portland beaverton bend eugene cost price',
            'a' => 'Call or text (503) 555-0167, use the contact form, or WhatsApp us. Charrettes and reviews across Portland, Beaverton, Bend, and Eugene are usually bookable within a couple of weeks.',
        ],
        7 => [
            'q' => 'deliverable turnaround report proposal timeline',
            'a' => 'Strategy memos typically land within one to two weeks after workshops. Complex net-zero studies vary — ask for a milestone schedule in the proposal.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for a green building consultancy about: {$prompt}",
            'description' => "Write a compelling service description for green building consulting: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a green building consulting SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this green building consulting operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching CanopyForge Consultants. We advise on green building strategy, materials, net-zero pathways, IAQ, water efficiency, and Living Building prep across Portland and the Willamette Valley. Call (503) 555-0167 for a consult.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the CanopyForge Consultants assistant for a Portland, OR green building consulting firm. Be concise and practical about strategy, materials, net-zero, IAQ, water efficiency, Living Building prep, and scheduling. Never invent certification guarantees.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are CanopyForge Consultants assistant (Portland green building). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
