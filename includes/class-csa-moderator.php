<?php
defined('ABSPATH') || exit;

class CSA_Moderator {
    public function status(int|string $current, CSA_Analysis_Result $result): int|string {
        $s = CSA_Settings::get();
        if ($result->score() >= (int)$s['spam_score']) return 'spam';
        if ($result->score() >= (int)$s['moderation_score']) return 0;
        return $current;
    }
}
