<?php

namespace App\Http\Controllers\avi_dveri;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Services\TagPageService;
use Illuminate\View\View;

class TagPageController extends Controller
{
    public function __construct(
        public TagPageService $tagPageService,
    ) {}

    public function show(Tag $tag): View
    {
        return $this->tagPageService->show($tag);
    }
}
