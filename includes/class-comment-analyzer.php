<?php

if (!defined('ABSPATH')) {
    exit;
}

class CSA_Comment_Analyzer
{
    private CSA_Link_Analyzer $link_analyzer;

    private CSA_Pattern_Analyzer $pattern_analyzer;

    public function __construct()
    {
        $this->link_analyzer =
            new CSA_Link_Analyzer();

        $this->pattern_analyzer =
            new CSA_Pattern_Analyzer();
    }

    public function analyze(
        array $comment_data
    ): CSA_Comment_Analysis_Result {

        $result =
            new CSA_Comment_Analysis_Result();

        $comment =
            $comment_data['comment_content'] ?? '';

        if (empty(trim($comment))) {

            $result->add_score(
                100,
                'empty_comment'
            );

            return $result;
        }

        $this->link_analyzer->analyze(
            $comment,
            $result
        );

        $this->pattern_analyzer->analyze(
            $comment,
            $result
        );

        return $result;
    }
}
