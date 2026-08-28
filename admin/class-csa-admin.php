<?php
defined('ABSPATH') || exit;

class CSA_Admin {
    public function register(): void {
        add_action('admin_menu', [$this, 'menu']);
        add_action('admin_init', [$this, 'settings']);
        add_filter('manage_edit-comments_columns', [$this, 'columns']);
        add_action('manage_comments_custom_column', [$this, 'column'], 10, 2);
    }

    public function menu(): void {
        add_options_page('Comment Security Analyzer', 'Comment Security', 'manage_options', 'csa-settings', [$this, 'page']);
    }

    public function settings(): void {
        register_setting('csa', CSA_Settings::OPTION, [$this, 'sanitize']);
    }

    public function sanitize(array $input): array {
        $old = CSA_Settings::get();
        return [
            'moderation_score' => max(0, min(100, absint($input['moderation_score'] ?? $old['moderation_score']))),
            'spam_score' => max(0, min(100, absint($input['spam_score'] ?? $old['spam_score']))),
            'allowed_languages' => array_values(array_intersect(['pt','en','es','fr','de'], array_map('sanitize_key', (array)($input['allowed_languages'] ?? [])))),
            'check_language' => !empty($input['check_language']),
            'language_score' => max(0, min(100, absint($input['language_score'] ?? 20))),
            'duplicate_score' => max(0, min(100, absint($input['duplicate_score'] ?? 35))),
            'rate_limit_score' => max(0, min(100, absint($input['rate_limit_score'] ?? 25))),
            'rate_limit_window' => max(60, min(DAY_IN_SECONDS, absint($input['rate_limit_window'] ?? 600))),
            'rate_limit_max' => max(1, min(100, absint($input['rate_limit_max'] ?? 5))),
            'keywords' => sanitize_textarea_field($input['keywords'] ?? ''),
            'delete_spam_automatically' => false,
        ];
    }

    public function page(): void {
        if (!current_user_can('manage_options')) return;
        $s = CSA_Settings::get();
        ?>
        <div class="wrap"><h1>Comment Security Analyzer</h1>
        <form method="post" action="options.php"><?php settings_fields('csa'); ?>
        <table class="form-table">
        <tr><th>Score para moderação</th><td><input type="number" name="csa_settings[moderation_score]" value="<?php echo esc_attr($s['moderation_score']); ?>"></td></tr>
        <tr><th>Score para spam</th><td><input type="number" name="csa_settings[spam_score]" value="<?php echo esc_attr($s['spam_score']); ?>"></td></tr>
        <tr><th>Detectar idioma</th><td><label><input type="checkbox" name="csa_settings[check_language]" value="1" <?php checked($s['check_language']); ?>> Ativado</label></td></tr>
        <tr><th>Idiomas permitidos</th><td><?php foreach (['pt'=>'Português','en'=>'Inglês','es'=>'Espanhol','fr'=>'Francês','de'=>'Alemão'] as $code=>$label): ?><label style="margin-right:12px"><input type="checkbox" name="csa_settings[allowed_languages][]" value="<?php echo esc_attr($code); ?>" <?php checked(in_array($code,$s['allowed_languages'],true)); ?>> <?php echo esc_html($label); ?></label><?php endforeach; ?></td></tr>
        <tr><th>Score idioma não permitido</th><td><input type="number" name="csa_settings[language_score]" value="<?php echo esc_attr($s['language_score']); ?>"></td></tr>
        <tr><th>Score comentário duplicado</th><td><input type="number" name="csa_settings[duplicate_score]" value="<?php echo esc_attr($s['duplicate_score']); ?>"></td></tr>
        <tr><th>Rate limit: máximo</th><td><input type="number" name="csa_settings[rate_limit_max]" value="<?php echo esc_attr($s['rate_limit_max']); ?>"> comentários</td></tr>
        <tr><th>Janela</th><td><input type="number" name="csa_settings[rate_limit_window]" value="<?php echo esc_attr($s['rate_limit_window']); ?>"> segundos</td></tr>
        <tr><th>Score rate limit</th><td><input type="number" name="csa_settings[rate_limit_score]" value="<?php echo esc_attr($s['rate_limit_score']); ?>"></td></tr>
        <tr><th>Keywords</th><td><textarea rows="12" cols="60" name="csa_settings[keywords]"><?php echo esc_textarea($s['keywords']); ?></textarea><p class="description">Uma expressão por linha.</p></td></tr>
        </table><?php submit_button(); ?></form></div>
        <?php
    }

    public function columns(array $columns): array {
        $columns['csa_score'] = 'CSA Risk';
        return $columns;
    }
    public function column(string $column, int $comment_id): void {
        if ($column !== 'csa_score') return;
        $score = get_comment_meta($comment_id, '_csa_score', true);
        $reasons = json_decode((string)get_comment_meta($comment_id, '_csa_reasons', true), true);
        if ($score === '') { echo '—'; return; }
        echo '<strong>' . esc_html($score) . '</strong>';
        if (is_array($reasons)) {
            $codes = array_column($reasons, 'code');
            echo '<br><small>' . esc_html(implode(', ', $codes)) . '</small>';
        }
    }
}
