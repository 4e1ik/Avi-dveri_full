<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Helpers\SlugGenerateHelper;
use App\Models\Tag;
use App\Services\TagPageService;
use Database\Seeders\TagSeeder;
use Illuminate\Console\Command;

class GenerateTagPagesCommand extends Command
{
    protected $signature = 'tags:generate-pages';

    protected $description = 'Создать blade-страницы для тегов, у которых ещё нет файла в tag-pages';

    public function handle(TagPageService $tagPageService, SlugGenerateHelper $slugGenerateHelper): int
    {
        $tags = Tag::query()->orderBy('name')->get(['name', 'slug']);

        if ($tags->isEmpty()) {
            $items = [];
            foreach (TagSeeder::NAMES as $name) {
                $slug = $slugGenerateHelper->slug($name);
                if (in_array($slug, Tag::RESERVED_SLUGS, true)) {
                    $slug .= '-tag';
                }
                $items[] = ['name' => $name, 'slug' => $slug];
            }
        } else {
            $items = $tags->map(fn (Tag $tag) => [
                'name' => $tag->name,
                'slug' => $tag->slug,
            ])->all();
        }

        $result = $tagPageService->generateMissingPages($items);

        $this->info("Создано: {$result['created']}. Пропущено (уже есть): {$result['skipped']}.");

        return self::SUCCESS;
    }
}
