<?php
defined('ABSPATH') || exit;

/*
 * Heurística deliberadamente conservadora.
 * Não exclui por idioma; apenas adiciona score quando há texto suficiente.
 */
class CSA_Language_Analyzer {
    private array $stopwords = [
        'pt' => ['de','que','não','para','com','uma','este','esta','muito','obrigado','artigo','comentário'],
        'en' => ['the','and','this','that','with','for','article','very','thank','great','comment'],
        'es' => ['que','para','con','una','este','esta','muy','gracias','artículo','comentario'],
        'fr' => ['que','avec','pour','dans','une','merci','article','commentaire','très'],
        'de' => ['und','mit','für','dass','eine','dieser','artikel','danke','sehr'],
    ];

    public function analyze(string $comment, CSA_Analysis_Result $result, array $settings): void {
        if (empty($settings['check_language'])) return;
        $text = mb_strtolower(preg_replace('/https?:\/\/\S+|www\.\S+/iu', '', wp_strip_all_tags($comment)));
        $words = preg_split('/[^\p{L}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        if (count($words) < 6) return;

        $scores = [];
        foreach ($this->stopwords as $lang => $list) {
            $scores[$lang] = count(array_intersect($words, $list));
        }
        arsort($scores);
        $language = array_key_first($scores);
        $confidence = $scores[$language] ?? 0;

        // Só considera quando há evidência mínima.
        if ($confidence < 2) return;
        if (!in_array($language, (array) $settings['allowed_languages'], true)) {
            $result->add((int)$settings['language_score'], 'foreign_language', [
                'language' => $language,
                'confidence_hits' => $confidence,
            ]);
        }
    }
}
