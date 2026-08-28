<?php
defined('ABSPATH') || exit;

class CSA_Link_Analyzer {
    public function analyze(string $comment, CSA_Analysis_Result $result): void {
        preg_match_all('~(?<!@)(?:(?:https?://|www\.)[^\s<>"\']+)~iu', wp_strip_all_tags($comment), $m);
        $links = array_values(array_unique($m[0] ?? []));

        if (!$links) return;
        $result->add(30, 'contains_link', ['count' => count($links)]);
        if (count($links) >= 2) $result->add(25, 'multiple_links', ['count' => count($links)]);
        if (mb_strlen(trim(wp_strip_all_tags($comment))) < 100) $result->add(20, 'short_comment_with_link');

        foreach ($links as $link) {
            $url = str_starts_with(strtolower($link), 'www.') ? 'https://' . $link : $link;
            $parts = wp_parse_url($url);
            if (empty($parts['host'])) {
                $result->add(30, 'invalid_link');
                continue;
            }
            if (!empty($parts['scheme']) && !in_array(strtolower($parts['scheme']), ['http','https'], true)) {
                $result->add(40, 'unsafe_scheme', ['scheme' => $parts['scheme']]);
            }
            if (filter_var($parts['host'], FILTER_VALIDATE_IP)) {
                $result->add(10, 'ip_address_link');
            }
        }
    }
}
