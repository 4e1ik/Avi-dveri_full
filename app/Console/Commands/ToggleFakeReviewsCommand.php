<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ReviewService;
use Illuminate\Console\Command;

class ToggleFakeReviewsCommand extends Command
{
    protected $signature = 'reviews:fake {action : hide|show}';

    protected $description = 'Скрыть или показать все фейковые отзывы';

    public function handle(ReviewService $reviewService): int
    {
        $action = $this->argument('action');

        if (!in_array($action, ['hide', 'show'], true)) {
            $this->error('action должен быть hide или show');

            return self::FAILURE;
        }

        $count = $reviewService->setFakeHidden($action === 'hide');

        $this->info($action === 'hide'
            ? "Скрыто фейковых отзывов: {$count}"
            : "Показано фейковых отзывов: {$count}");

        return self::SUCCESS;
    }
}
