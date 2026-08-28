<?php
defined('ABSPATH') || exit;

class CSA_Analysis_Result {
    private int $score = 0;
    private array $reasons = [];

    public function add(int $points, string $code, array $context = []): void {
        $this->score += max(0, $points);
        $this->reasons[] = ['code' => $code, 'points' => max(0, $points), 'context' => $context];
    }
    public function score(): int { return $this->score; }
    public function reasons(): array { return $this->reasons; }
}
