<?php

namespace App;

class Chatbot
{
    public function answer(string $message, string $locale): string
    {
        $settings = config("sabibu.chatbot.$locale", config('sabibu.chatbot.en'));
        $translations = config("sabibu.translations.$locale", config('sabibu.translations.en'));
        $normalizedMessage = $this->normalize($message);

        if ($this->isGreeting($normalizedMessage, $settings['greetings'])) {
            return $settings['welcome'];
        }

        $tokens = $this->tokens($normalizedMessage, $settings['stop_words']);
        $bestScore = 0;
        $answer = $settings['fallback'];

        foreach ($this->intents($settings, $translations) as $intent) {
            $score = count(array_intersect($tokens, $intent['keywords']));

            if ($score > $bestScore) {
                $bestScore = $score;
                $answer = $intent['answer'];
            }
        }

        return $answer;
    }

    private function isGreeting(string $normalizedMessage, array $greetings): bool
    {
        foreach ($greetings as $greeting) {
            if (in_array($greeting, explode(' ', $normalizedMessage), true)) {
                return true;
            }
        }

        return false;
    }

    private function intents(array $settings, array $translations): array
    {
        $stopWords = $settings['stop_words'];
        $intents = [];

        foreach ($translations['q'] as $index => [$question, $answer]) {
            $keywords = array_merge(
                $this->tokens($this->normalize($question), $stopWords),
                $settings['faq_keywords'][$index] ?? [],
            );

            $intents[] = [
                'keywords' => array_values(array_unique($keywords)),
                'answer' => $answer,
            ];
        }

        foreach ($translations['p'] as $index => [, $title, $description]) {
            $keywords = array_merge(
                $this->tokens($this->normalize($title), $stopWords),
                $settings['product_keywords'][$index] ?? [],
            );

            $intents[] = [
                'keywords' => array_values(array_unique($keywords)),
                'answer' => $title.'. '.$description.' '.$settings['product_prompt'],
            ];
        }

        foreach ($settings['intents'] as $intent) {
            $intents[] = [
                'keywords' => $intent['keywords'],
                'answer' => $intent['answer'],
            ];
        }

        return $intents;
    }

    private function tokens(string $normalized, array $stopWords): array
    {
        return array_values(array_filter(
            explode(' ', $normalized),
            fn (string $token): bool => $token !== '' && mb_strlen($token) > 1 && ! in_array($token, $stopWords, true),
        ));
    }

    private function normalize(string $value): string
    {
        $lowercase = mb_strtolower($value);
        $cleaned = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $lowercase) ?? '';

        return trim(preg_replace('/\s+/u', ' ', $cleaned) ?? '');
    }
}
