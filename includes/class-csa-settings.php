<?php
defined('ABSPATH') || exit;

class CSA_Settings {
    public const OPTION = 'csa_settings';

    public static function defaults(): array {
        return [
            'moderation_score' => 40,
            'spam_score' => 70,
            'allowed_languages' => ['pt', 'en', 'es'],
            'check_language' => true,
            'language_score' => 20,
            'duplicate_score' => 35,
            'rate_limit_score' => 25,
            'rate_limit_window' => 600,
            'rate_limit_max' => 5,
            'keywords' => "casino\nviagra\ncialis\ncrypto investment\nbitcoin investment\nbuy now\nclick here\nseo service\nbacklinks\nguest post\nonline pharmacy\ncheap traffic",
            'delete_spam_automatically' => false,
        ];
    }

    public static function activate(): void {
        if (false === get_option(self::OPTION, false)) {
            add_option(self::OPTION, self::defaults());
        }
    }

    public static function get(): array {
        return wp_parse_args((array) get_option(self::OPTION, []), self::defaults());
    }
}
