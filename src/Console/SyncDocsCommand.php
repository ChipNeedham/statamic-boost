<?php

declare(strict_types=1);

namespace StatamicBoost\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand('statamic-boost:sync-docs', 'Clone or update the Statamic documentation repository')]
class SyncDocsCommand extends Command
{
    protected $signature = 'statamic-boost:sync-docs
                            {--branch= : The branch to clone}
                            {--force : Delete and re-clone the docs}';

    public function handle(): int
    {
        $docsPath = config('statamic-boost.docs_path');
        $repo = config('statamic-boost.docs_repo');
        $branch = $this->option('branch') ?: config('statamic-boost.docs_branch');

        if ($this->option('force') && is_dir($docsPath)) {
            $this->components->task('Removing existing docs', function () use ($docsPath): void {
                Process::run(['rm', '-rf', $docsPath])->throw();
            });
        }

        if (is_dir($docsPath.'/.git')) {
            $this->components->task('Updating docs', function () use ($docsPath, $branch): void {
                Process::path($docsPath)
                    ->run(['git', 'checkout', $branch])
                    ->throw();

                Process::path($docsPath)
                    ->run(['git', 'pull', '--ff-only'])
                    ->throw();
            });

            $this->components->info('Docs updated successfully.');

            return self::SUCCESS;
        }

        $parentDir = dirname($docsPath);

        if (! is_dir($parentDir)) {
            mkdir($parentDir, 0755, true);
        }

        $this->components->task('Cloning docs', function () use ($repo, $branch, $docsPath): void {
            Process::run([
                'git', 'clone',
                '--depth', '1',
                '--single-branch',
                '--branch', $branch,
                $repo,
                $docsPath,
            ])->throw();
        });

        $this->components->info('Docs cloned successfully.');

        return self::SUCCESS;
    }
}
