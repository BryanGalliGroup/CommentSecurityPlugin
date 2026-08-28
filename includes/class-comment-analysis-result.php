<?php

if (!defined('ABSPATH')) {
    exit;
}

class CSA_Comment_Analysis_Result
{
    private int $score = 0;

    private array $reasons = [];

    public function add_score(
        int $points,
        string $reason
    ): void {
        $this->score += $points;

        $this->reasons[] = [
            'points' => $points,
            'reason' => $reason,
        ];
    }

    public function get_score(): int
    {
        return $this->score;
    }

    public function get_reasons(): array
    {
        return $this->reasons;
    }

    public function to_array(): array
    {
        return [
            'score' => $this->score,
            'reasons' => $this->reasons,
        ];
    }
}
