<?php

declare(strict_types=1);

namespace StatamicBoost\Search;

class DocSearcher
{
    public function __construct(private DocIndex $index) {}

    /**
     * Search documents for the given queries.
     *
     * @param  array<int, string>  $queries
     * @return list<array{title: string, collection: string, path: string, score: float, content: string}>
     */
    public function search(array $queries, ?string $collection = null, int $tokenLimit = 4000): array
    {
        $documents = $this->index->documents();

        if ($collection !== null) {
            $documents = $documents->where('collection', $collection);
        }

        $scored = [];

        foreach ($documents as $doc) {
            $totalScore = 0.0;

            foreach ($queries as $query) {
                $totalScore += $this->scoreDocument($doc, $query);
            }

            if ($totalScore > 0) {
                $scored[] = [
                    'doc' => $doc,
                    'score' => $totalScore,
                ];
            }
        }

        usort($scored, fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        return $this->formatResults($scored, $queries, $tokenLimit);
    }

    /**
     * Score a document against a single query string.
     *
     * @param  array{
     *     path: string,
     *     filename: string,
     *     collection: string,
     *     frontmatter: array<string, mixed>,
     *     title: string,
     *     intro: string,
     *     sections: list<array{heading: string, content: string}>,
     *     body: string,
     * }  $doc
     */
    private function scoreDocument(array $doc, string $query): float
    {
        $terms = preg_split('/\s+/', strtolower(trim($query)));

        if ($terms === false || $terms === []) {
            return 0.0;
        }

        $score = 0.0;
        $titleLower = strtolower($doc['title']);
        $filenameLower = strtolower($doc['filename']);
        $introLower = strtolower($doc['intro']);
        $bodyLower = strtolower($doc['body']);

        foreach ($terms as $term) {
            if ($term === '') {
                continue;
            }

            // Exact title match
            if ($titleLower === strtolower($query)) {
                $score += 100;
            }

            // Title contains term
            if (str_contains($titleLower, $term)) {
                $score += 50;
            }

            // Filename match
            if (str_contains($filenameLower, $term)) {
                $score += 40;
            }

            // Intro contains term
            if (str_contains($introLower, $term)) {
                $score += 30;
            }

            // Section heading match
            foreach ($doc['sections'] as $section) {
                if (str_contains(strtolower($section['heading']), $term)) {
                    $score += 20;
                }
            }

            // Body occurrence (5pts per occurrence, capped at 25)
            $occurrences = substr_count($bodyLower, $term);
            $score += min($occurrences * 5, 25);
        }

        // All-terms-match bonus: if every term appears in the body
        $allTermsMatch = true;

        foreach ($terms as $term) {
            if ($term !== '' && ! str_contains($bodyLower, $term)) {
                $allTermsMatch = false;

                break;
            }
        }

        if ($allTermsMatch && count($terms) > 1) {
            $score *= 1.5;
        }

        return $score;
    }

    /**
     * Format scored results into markdown, respecting token limit.
     *
     * @param  list<array{doc: array<string, mixed>, score: float}>  $scored
     * @param  array<int, string>  $queries
     * @return list<array{title: string, collection: string, path: string, score: float, content: string}>
     */
    private function formatResults(array $scored, array $queries, int $tokenLimit): array
    {
        $results = [];
        $tokensUsed = 0;
        $charLimit = $tokenLimit * 4;

        foreach ($scored as $item) {
            $doc = $item['doc'];
            $content = $this->buildRelevantContent($doc, $queries);
            $contentLength = strlen($content);

            if ($tokensUsed + $contentLength > $charLimit && $results !== []) {
                break;
            }

            $results[] = [
                'title' => $doc['title'],
                'collection' => $doc['collection'],
                'path' => $doc['path'],
                'score' => $item['score'],
                'content' => $content,
            ];

            $tokensUsed += $contentLength;
        }

        return $results;
    }

    /**
     * Build relevant content for a document, prioritizing matching sections.
     *
     * @param  array{
     *     path: string,
     *     filename: string,
     *     collection: string,
     *     frontmatter: array<string, mixed>,
     *     title: string,
     *     intro: string,
     *     sections: list<array{heading: string, content: string}>,
     *     body: string,
     * }  $doc
     * @param  array<int, string>  $queries
     */
    private function buildRelevantContent(array $doc, array $queries): string
    {
        $parts = [];

        if ($doc['title'] !== '') {
            $parts[] = "# {$doc['title']}";
        }

        if ($doc['intro'] !== '') {
            $parts[] = $doc['intro'];
        }

        $queryLower = strtolower(implode(' ', $queries));
        $terms = array_filter(preg_split('/\s+/', $queryLower) ?: []);

        foreach ($doc['sections'] as $section) {
            $headingLower = strtolower($section['heading']);
            $contentLower = strtolower($section['content']);

            $isRelevant = false;

            foreach ($terms as $term) {
                if (str_contains($headingLower, $term) || str_contains($contentLower, $term)) {
                    $isRelevant = true;

                    break;
                }
            }

            if ($isRelevant) {
                $parts[] = "## {$section['heading']}\n{$section['content']}";
            }
        }

        // If no relevant sections found, include all sections
        if (count($parts) <= 2) {
            $parts = [];

            if ($doc['title'] !== '') {
                $parts[] = "# {$doc['title']}";
            }

            $parts[] = $doc['body'];
        }

        return implode("\n\n", $parts);
    }
}
