<?php

namespace App\Http\Controllers\avi_dveri\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MetaPageRequest;
use App\Models\MetaTag;
use App\Support\AdminMetaPages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MetaTagsPageController extends Controller
{
    public function pages(): View
    {
        $pages = AdminMetaPages::PAGES;
        return view('avi-dveri.admin.meta.pages.pages', compact('pages'));
    }

    public function editPageTemplate(Request $request): View|RedirectResponse
    {
        $pages = AdminMetaPages::PAGES;
        $slug = $request->input('slug');
        if ($slug === null || !isset($pages[$slug])) {
            abort(404, 'Неизвестная страница');
        }
        $metaTag = MetaTag::where('slug', $slug)->first();
        if ($metaTag === null) {
            $metaTag = MetaTag::create([
                'slug' => $slug,
                'meta_title' => null,
                'meta_description' => null,
            ]);
        }
        $title = $pages[$slug];
        $formAction = route('admin_meta_page_template_update');
        $backUrl = route('admin_meta_pages');
        $backLabel = 'Назад к страницам';
        return view('avi-dveri.admin.meta.pages.page_edit', compact('metaTag', 'title', 'formAction', 'backUrl', 'backLabel'));
    }

    public function updatePageTemplate(MetaPageRequest $request): RedirectResponse
    {
        $pages = AdminMetaPages::PAGES;
        $slug = $request->input('slug');
        if ($slug === null || !isset($pages[$slug])) {
            return redirect()->route('admin_meta_pages')->with('false', 'Неизвестная страница.');
        }
        $metaTag = MetaTag::where('slug', $slug)->first();
        $metaTag->update([
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
        ]);
        return redirect()->route('admin_meta_pages')->with('success', 'Мета-теги сохранены.');
    }
}
