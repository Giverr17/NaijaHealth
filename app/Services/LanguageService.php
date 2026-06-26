<?php

namespace App\Services;

use Google\Cloud\Translate\V3\Client\TranslationServiceClient;
use Illuminate\Support\Facades\Cache;

class LanguageService
{
    /**
     * Create a new class instance.
     */

    protected TranslationServiceClient $client;
    public function __construct()
    {
        $this->client = new TranslationServiceClient();
    }

    public function translate(string $text, string $targetLang)
    {
        if ($targetLang == "en")
            return $text;

        $cacheKey = 'translate_' . md5($text) . '_' . $targetLang;
        return Cache::remember($cacheKey, 86400, function () use ($text, $targetLang) {
            $result = $this->client->translateText($text, [
                'target' => $targetLang,
                'source' => 'en',
            ]);
            return $result['text'];

        });
    }

      public function supportedLanguages(): array
    {
        return [
            'en'  => 'English',
            'yo'  => 'Yoruba',
            'ha'  => 'Hausa',
            'ig'  => 'Igbo',
            'pcm' => 'Pidgin', 
        ];
    }
}
