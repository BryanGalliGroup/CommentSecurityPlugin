<?php

if (!defined('ABSPATH')) {
    exit;
}

class CSA_Link_Analyzer
{
    public function analyze(
        string $comment,
        CSA_Comment_Analysis_Result $result
    ): void {

        preg_match_all(
            '/https?:\/\/[^\s<>"\']+/iu',
            $comment,
            $matches
        );

        $links = $matches[0] ?? [];

        if (count($links) === 0) {
            return;
        }

        $result->add_score(
            30,
            'contains_link'
        );

        if (count($links) >= 2) {
            $result->add_score(
                25,
                'contains_multiple_links'
            );
        }

        $comment_length = mb_strlen(
            trim(
                wp_strip_all_tags($comment)
            )
        );

        if ($comment_length < 100) {
            $result->add_score(
                20,
                'short_comment_with_link'
            );
        }

        foreach ($links as $link) {
            $this->analyze_link(
                $link,
                $result
            );
        }
    }

    private function analyze_link(
        string $link,
        CSA_Comment_Analysis_Result $result
    ): void {

        $url = esc_url_raw($link);

        if (empty($url)) {
            $result->add_score(
                30,
                'invalid_url'
            );

            return;
        }

        $parsed_url = wp_parse_url($url);

        if (
            empty($parsed_url['scheme']) ||
            empty($parsed_url['host'])
        ) {
            $result->add_score(
                30,
                'invalid_url_structure'
            );

            return;
        }

        if (
            !in_array(
                strtolower($parsed_url['scheme']),
                ['http', 'https'],
                true
            )
        ) {
            $result->add_score(
                40,
                'unsafe_url_scheme'
            );
        }
    }
}
