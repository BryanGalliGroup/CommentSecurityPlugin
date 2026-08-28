<?php
defined('ABSPATH') || exit;

class CSA_Comment_Analyzer {
    public function __construct(
        private CSA_Link_Analyzer $links = new CSA_Link_Analyzer(),
        private CSA_Pattern_Analyzer $patterns = new CSA_Pattern_Analyzer(),
        private CSA_Language_Analyzer $language = new CSA_Language_Analyzer(),
        private CSA_Duplicate_Analyzer $duplicates = new CSA_Duplicate_Analyzer(),
        private CSA_Rate_Limit_Analyzer $rate = new CSA_Rate_Limit_Analyzer(),
    ) {}

    public function analyze(array $data): CSA_Analysis_Result {
        $result = new CSA_Analysis_Result();
        $comment = (string)($data['comment_content'] ?? '');
        $settings = CSA_Settings::get();

        if (!trim(wp_strip_all_tags($comment))) {
            $result->add(100, 'empty_comment');
            return $result;
        }

        $this->links->analyze($comment, $result);
        $this->patterns->analyze($comment, $result, $settings);
        $this->language->analyze($comment, $result, $settings);
        $this->duplicates->analyze($data, $result, $settings);
        $this->rate->analyze($data, $result, $settings);
        return $result;
    }
}
