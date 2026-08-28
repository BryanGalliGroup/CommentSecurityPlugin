<?php
defined('ABSPATH') || exit;

class CSA_Duplicate_Analyzer {
    public function analyze(array $data, CSA_Analysis_Result $result, array $settings): void {
        global $wpdb;
        $content = trim(wp_strip_all_tags((string)($data['comment_content'] ?? '')));
        if (mb_strlen($content) < 20) return;

        $hash = hash('sha256', mb_strtolower(preg_replace('/\s+/u', ' ', $content)));
        $cache_key = 'csa_dup_' . $hash;
        if (wp_cache_get($cache_key, 'csa')) {
            $result->add((int)$settings['duplicate_score'], 'duplicate_comment_cache');
            return;
        }

        $sql = $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->comments}
             WHERE comment_approved NOT IN ('trash','spam')
             AND comment_content = %s",
            $content
        );
        $count = (int)$wpdb->get_var($sql);
        if ($count > 0) {
            $result->add((int)$settings['duplicate_score'], 'duplicate_comment', ['matches' => $count]);
            wp_cache_set($cache_key, true, 'csa', 300);
        }
    }
}
