<?php

if (!defined('ABSPATH')) {
    exit;
}

require_once CSA_PLUGIN_DIR . 'includes/class-comment-analysis-result.php';
require_once CSA_PLUGIN_DIR . 'includes/class-link-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-pattern-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-comment-analyzer.php';
require_once CSA_PLUGIN_DIR . 'includes/class-comment-moderator.php';

class CSA_Plugin
{
    public function register(): void
    {
        add_filter(
            'pre_comment_approved',
            [$this, 'analyze_comment'],
            10,
            2
        );
    }

    public function analyze_comment(
        int|string $approved,
        array $comment_data
    ): int|string {

        $analyzer = new CSA_Comment_Analyzer();

        $result = $analyzer->analyze($comment_data);

        $moderator = new CSA_Comment_Moderator();

        return $moderator->determine_status(
            $approved,
            $result
        );
    }
}
