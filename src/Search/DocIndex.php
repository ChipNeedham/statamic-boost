<?php

declare(strict_types=1);

namespace StatamicBoost\Search;

use Illuminate\Support\Collection;
use Symfony\Component\Finder\Finder;

class DocIndex
{
    /**
     * Cached collection of parsed documents.
     *
     * @var Collection<int, array{
     *     path: string,
     *     filename: string,
     *     collection: string,
     *     frontmatter: array<string, mixed>,
     *     title: string,
     *     intro: string,
     *     sections: list<array{heading: string, content: string}>,
     *     body: string,
     * }>|null
     */
    private ?Collection $documents = null;

    /**
     * @param  array<int, string>|null  $collections
     */
    public function __construct(
        private string $docsPath,
        private ?array $collections = null,
    ) {}

    /**
     * @return Collection<int, array{
     *     path: string,
     *     filename: string,
     *     collection: string,
     *     frontmatter: array<string, mixed>,
     *     title: string,
     *     intro: string,
     *     sections: list<array{heading: string, content: string}>,
     *     body: string,
     * }>
     */
    public function documents(): Collection
    {
        if ($this->documents !== null) {
            return $this->documents;
        }

        $this->documents = $this->buildIndex();

        return $this->documents;
    }

    /**
     * Get all unique collection names from the indexed documents.
     *
     * @return list<string>
     */
    public function collections(): array
    {
        return $this->documents()
            ->pluck('collection')
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * Clear the cached index so it gets rebuilt on next access.
     */
    public function refresh(): void
    {
        $this->documents = null;
    }

    /**
     * @return Collection<int, array{
     *     path: string,
     *     filename: string,
     *     collection: string,
     *     frontmatter: array<string, mixed>,
     *     title: string,
     *     intro: string,
     *     sections: list<array{heading: string, content: string}>,
     *     body: string,
     * }>
     */
    private function buildIndex(): Collection
    {
        $contentPath = $this->docsPath.'/content/collections';

        if (! is_dir($contentPath)) {
            return collect();
        }

        $finder = new Finder;
        $finder->files()->name('*.md')->in($contentPath)->sortByName();

        $parser = new DocParser;
        $documents = collect();

        foreach ($finder as $file) {
            $relativePath = $file->getRelativePathname();
            $pathParts = explode(DIRECTORY_SEPARATOR, $relativePath);
            $collection = $pathParts[0] ?? '';

            if ($this->collections !== null && ! in_array($collection, $this->collections, true)) {
                continue;
            }

            $parsed = $parser->parse($file->getContents());

            $documents->push([
                'path' => $relativePath,
                'filename' => $file->getFilenameWithoutExtension(),
                'collection' => $collection,
                ...$parsed,
            ]);
        }

        return $documents;
    }
}
