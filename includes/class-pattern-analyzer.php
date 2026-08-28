<?php

if (!defined('ABSPATH')) {
    exit;
}

class CSA_Pattern_Analyzer
{
    private array $spam_keywords = [
        'casino',
        'viagra',
        'cialis',
        'crypto investment',
        'bitcoin investment',
        'buy now',
        'click here',
        'seo service',
        'seo services',
        'backlinks',
        'guest post',
        'cheap traffic',
        'online pharmacy',
        'loan',
    ];

    public function analyze(
        string $comment,
        CSA_Comment_Analysis_Result $result
    ): void {

        $normalized_comment = mb_strtolower(
            wp_strip_all_tags($comment)
        );

        foreach ($this->spam_keywords as $keyword) {

            if (
                str_contains(
                    $normalized_comment,
                    $keyword
                )
            ) {
                $result->add_score(
                    15,
                    'spam_keyword:' . $keyword
                );
            }
        }

        $this->analyze_repeated_characters(
            $normalized_comment,
            $result
        );
    }

    private function analyze_repeated_characters(
        string $comment,
        CSA_Comment_Analysis_Result $result
    ): void {

        if (
            preg_match(
                '/(.)\1{10,}/u',
                $comment
            )
        ) {
            $result->add_score(
                10,
                'excessive_repeated_characters'
            );
        }
    }
}
