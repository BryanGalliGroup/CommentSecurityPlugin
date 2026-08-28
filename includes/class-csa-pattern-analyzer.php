<?php
defined('ABSPATH') || exit;

class CSA_Pattern_Analyzer {
    public function analyze(string $comment, CSA_Analysis_Result $result, array $settings): void {
        $text = mb_strtolower(wp_strip_all_tags($comment));
        $keywords = preg_split('/\r\n|\r|\n/', (string) $settings['keywords']);
        foreach (array_filter(array_map('trim', $keywords)) as $keyword) {
            if (mb_stripos($text, mb_strtolower($keyword)) !== false) {
                $result->add(15, 'spam_keyword', ['keyword' => $keyword]);
            }
        }
        if (preg_match('/(.)\1{10,}/u', $text)) $result->add(10, 'repeated_characters');
        if (preg_match('/[^\p{L}\p{N}\s\p{P}]{8,}/u', $text)) $result->add(10, 'unusual_character_sequence');
    }
}
