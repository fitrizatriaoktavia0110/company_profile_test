<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\Page;
use App\Models\PageMedia;
use App\Models\PageSection;
use App\Models\PageText;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VisualEditorController extends Controller
{
    private const LAYOUTS = ['default', 'image-left', 'image-right', 'centered', 'grid-2', 'grid-3'];

    private const ELEMENT_FIELDS = [
        'service' => [Service::class, ['title', 'short_description', 'description']],
        'career' => [Career::class, ['title', 'description', 'department', 'location', 'employment_type']],
        'portfolio' => [Portfolio::class, ['title', 'summary', 'description']],
    ];

    public function index(Request $request)
    {
        $pages = Page::with('sections')->orderBy('id')->get();
        $page = $pages->firstWhere('slug', $request->query('page')) ?? $pages->first();

        return view('admin.visual-editor.index', [
            'pages' => $pages,
            'page' => $page,
            'settings' => SiteSetting::first() ?? new SiteSetting,
            'previewUrl' => $page && $page->slug !== 'beranda' ? url($page->slug) : url('/'),
        ]);
    }

    public function saveElement(Request $request)
    {
        $data = $request->validate([
            'target' => ['required', 'string', 'regex:/^(?:(?:service|career|portfolio):\d+:[a-z_]+|text:\d+:[a-z0-9_.-]+)$/'],
            'value' => ['required', 'string', 'max:5000'],
        ]);

        if (str_starts_with($data['target'], 'text:')) {
            [, $pageId, $key] = explode(':', $data['target'], 3);
            PageText::updateOrCreate(
                ['page_id' => (int) $pageId, 'key' => $key],
                ['value' => $data['value']]
            );

            return response()->json(['saved' => true]);
        }

        [$model, $id, $field] = explode(':', $data['target']);
        [$class, $allowed] = self::ELEMENT_FIELDS[$model];
        abort_unless(in_array($field, $allowed, true), 422);

        $class::findOrFail((int) $id)->update([$field => $data['value']]);

        return response()->json(['saved' => true]);
    }

    public function saveMedia(Request $request)
    {
        $data = $request->validate([
            'target' => ['required', 'string', 'regex:/^media:\d+:[a-z0-9_.-]+$/'],
            'file' => ['required', 'image', 'mimes:jpeg,png,webp,gif', 'max:3072'],
        ]);

        [, $pageId, $key] = explode(':', $data['target'], 3);
        $page = Page::findOrFail((int) $pageId);
        $file = $data['file'];

        PageMedia::updateOrCreate(
            ['page_id' => $page->id, 'key' => $key],
            ['mime' => $file->getMimeType(), 'data' => base64_encode(file_get_contents($file->getRealPath()))]
        );

        return response()->json(['saved' => true]);
    }

    public function resetMedia(Request $request)
    {
        $data = $request->validate(['page_id' => ['required', 'integer']]);
        PageMedia::where('page_id', $data['page_id'])->delete();

        return response()->json(['saved' => true]);
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'page_id' => ['required', 'exists:pages,id'],
            'sections' => ['nullable', 'array'],
            'sections.*.id' => ['required', 'integer', 'exists:page_sections,id'],
            'sections.*.title' => ['nullable', 'string', 'max:255'],
            'sections.*.subtitle' => ['nullable', 'string', 'max:255'],
            'sections.*.button_text' => ['nullable', 'string', 'max:100'],
            'sections.*.button_url' => ['nullable', 'string', 'max:255'],
            'sections.*.sort_order' => ['nullable', 'integer'],
            'sections.*.icon' => ['nullable', 'string', 'max:100'],
            'sections.*.layout_variant' => ['nullable', Rule::in(self::LAYOUTS)],
            'primary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'font_heading' => ['nullable', 'regex:/^[A-Za-z0-9 ]+$/'],
            'font_body' => ['nullable', 'regex:/^[A-Za-z0-9 ]+$/'],
            'border_radius' => ['nullable', 'in:sharp,rounded-md,rounded-2xl'],
            'header_style' => ['nullable', 'in:sticky,static'],
        ]);

        $page = Page::findOrFail($data['page_id']);
        $pageSectionIds = $page->sections()->pluck('id')->all();

        foreach ($data['sections'] ?? [] as $i => $row) {
            if (! in_array((int) $row['id'], $pageSectionIds, true)) {
                continue;
            }
            $section = PageSection::findOrFail($row['id']);
            $extra = $section->extra_data ?? [];
            $extra['icon'] = $row['icon'] ?? null;
            $extra['layout_variant'] = $row['layout_variant'] ?? 'default';
            $section->update([
                'title' => $row['title'] ?? null,
                'subtitle' => $row['subtitle'] ?? null,
                'button_text' => $row['button_text'] ?? null,
                'button_url' => $row['button_url'] ?? null,
                'sort_order' => (int) ($row['sort_order'] ?? 0),
                'is_active' => $request->boolean("sections.$i.is_active"),
                'extra_data' => $extra,
            ]);
        }

        $settings = SiteSetting::first();
        SiteSetting::updateOrCreate(['id' => 1], [
            'site_name' => $settings?->site_name ?: 'PT. Durio Indigo',
            'primary_color' => $data['primary_color'] ?? $settings?->primary_color ?? '#2c3364',
            'secondary_color' => $data['secondary_color'] ?? $settings?->secondary_color ?? '#efd071',
            'background_color' => $data['background_color'] ?? $settings?->background_color ?? '#ffffff',
            'font_heading' => $data['font_heading'] ?? $settings?->font_heading ?? 'Plus Jakarta Sans',
            'font_body' => $data['font_body'] ?? $settings?->font_body ?? 'Plus Jakarta Sans',
            'border_radius' => $data['border_radius'] ?? 'rounded-md',
            'header_style' => $data['header_style'] ?? 'sticky',
        ]);

        return redirect()
            ->route('admin.visual-editor.index', ['page' => $page->slug])
            ->with('success', 'Perubahan tata letak disimpan.');
    }
}
