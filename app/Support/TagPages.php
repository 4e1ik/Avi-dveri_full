<?php

namespace App\Support;

final class TagPages
{
    public const VIEW_PREFIX = 'avi-dveri.avi-dveri.tag-pages.';

    public const DIRECTORY = 'avi-dveri/avi-dveri/tag-pages';

    public static function viewName(string $slug): string
    {
        return self::VIEW_PREFIX . $slug;
    }

    public static function directoryPath(): string
    {
        return resource_path('views/' . self::DIRECTORY);
    }

    public static function filePath(string $slug): string
    {
        return self::directoryPath() . '/' . $slug . '.blade.php';
    }

    public static function hasPage(string $slug): bool
    {
        if ($slug === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) {
            return false;
        }

        return is_file(self::filePath($slug));
    }
}
