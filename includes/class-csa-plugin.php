<?php
defined('ABSPATH') || exit;

class CSA_Plugin {
    private ?CSA_Analysis_Result $pending = null;

    public function register(): void {
        add_filter('pre_comment_approved', [$this, 'pre_approve'], 10, 2);
        add_action('comment_post', [$this, 'persist'], 10, 3);
        if (is_admin()) (new CSA_Admin())->register();
    }

    public function pre_approve(int|string $approved, array $data): int|string {
        $this->pending = (new CSA_Comment_Analyzer())->analyze($data);
        return (new CSA_Moderator())->status($approved, $this->pending);
    }

    public function persist(int $comment_id, int|string $approved, array $data): void {
        if (!$this->pending) return;
        update_comment_meta($comment_id, '_csa_score', $this->pending->score());
        update_comment_meta($comment_id, '_csa_reasons', wp_json_encode($this->pending->reasons(), JSON_UNESCAPED_UNICODE));
        update_comment_meta($comment_id, '_csa_analyzed_at', current_time('mysql', true));
        $this->pending = null;
    }
}
