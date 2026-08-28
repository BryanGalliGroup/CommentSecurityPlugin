<?php
defined('ABSPATH') || exit;

class CSA_Rate_Limit_Analyzer {
    public function analyze(array $data, CSA_Analysis_Result $result, array $settings): void {
        $ip = (string)($data['comment_author_IP'] ?? '');
        if (!filter_var($ip, FILTER_VALIDATE_IP)) return;

        $window = max(60, (int)$settings['rate_limit_window']);
        $max = max(1, (int)$settings['rate_limit_max']);
        $key = 'csa_rate_' . hash('sha256', $ip);
        $state = get_transient($key);
        $state = is_array($state) ? $state : ['count' => 0];
        $state['count']++;

        set_transient($key, $state, $window);

        if ($state['count'] > $max) {
            $result->add((int)$settings['rate_limit_score'], 'rate_limit_exceeded', [
                'count' => $state['count'],
                'window' => $window,
            ]);
        }
    }
}
