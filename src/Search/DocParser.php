<?php

declare(strict_types=1);

namespace StatamicBoost\Search;

use Symfony\Component\Yaml\Yaml;

class DocParser
{
    /**
     * Parse a markdown file into frontmatter and sections.
     *
     * @return array{
     *     frontmatter: array<string, mixed>,
     *     title: string,
     *     intro: string,
     *     sections: list<array{heading: string, content: string}>,
     *     body: string,
     * }
     */
    public function parse(string $content): array
    {
        $frontmatter = [];
        $body = $content;

        if (str_starts_with(trim($content), '---')) {
            $parts = preg_split('/^---\s*$/m', $content, 3);

            if ($parts !== false && count($parts) >= 3) {
                $frontmatter = Yaml::parse(trim($parts[1])) ?? [];
                $body = trim($parts[2]);
            }
        }

        $title = $frontmatter['title'] ?? '';
        $intro = $this->extractIntro($body);
        $sections = $this->extractSections($body);

        return [
            'frontmatter' => $frontmatter,
            'title' => $title,
            'intro' => $intro,
            'sections' => $sections,
            'body' => $body,
        ];
    }

    /**
     * Extract the introduction text before the first heading.
     */
    private function extractIntro(string $body): string
    {
        $lines = explode("\n", $body);
        $intro = [];

        foreach ($lines as $line) {
            if (preg_match('/^#{1,6}\s/', $line)) {
                break;
            }

            $intro[] = $line;
        }

        return trim(implode("\n", $intro));
    }

    /**
     * Extract heading-based sections from the markdown body.
     *
     * @return list<array{heading: string, content: string}>
     */
    private function extractSections(string $body): array
    {
        $sections = [];
        $currentHeading = '';
        $currentContent = [];

        foreach (explode("\n", $body) as $line) {
            if (preg_match('/^(#{1,6})\s+(.+)$/', $line, $matches)) {
                if ($currentHeading !== '') {
                    $sections[] = [
                        'heading' => $currentHeading,
                        'content' => trim(implode("\n", $currentContent)),
                    ];
                }

                $currentHeading = $matches[2];
                $currentContent = [];
            } else {
                $currentContent[] = $line;
            }
        }

        if ($currentHeading !== '') {
            $sections[] = [
                'heading' => $currentHeading,
                'content' => trim(implode("\n", $currentContent)),
            ];
        }

        return $sections;
    }
}
