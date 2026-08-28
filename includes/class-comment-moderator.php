<?php

if (!defined('ABSPATH')) {
    exit;
}

class CSA_Comment_Moderator
{
    private const MODERATION_SCORE = 40;

    private const SPAM_SCORE = 70;

    public function determine_status(
        int|string $current_status,
        CSA_Comment_Analysis_Result $result
    ): int|string {

        $score = $result->get_score();

        if ($score >= self::SPAM_SCORE) {
            return 'spam';
        }

        if ($score >= self::MODERATION_SCORE) {
            return 0;
        }

        return $current_status;
    }
}
