<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageContentController extends Controller
{
    private const RESERVED_SLUGS = ['login', 'logout', 'admin', 'kontak', 'tentang', 'layanan', 'portofolio', 'karir'];

    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::withCount('sections')->orderBy('title')->get()]);
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', Rule::notIn(self::RESERVED_SLUGS), Rule::unique('pages', 'slug')],
        ]);

        $page = Page::create($data);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Halaman dibuat. Tambahkan bagian konten di bawah.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', [
            'page' => $page,
            'sections' => $page->sections()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $request->merge(['slug' => $request->input('slug') ?: Str::slug($request->input('title'))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            // Halaman bawaan boleh mempertahankan slug reserved-nya sendiri.
            'slug' => ['required', 'string', 'max:150', Rule::notIn(array_diff(self::RESERVED_SLUGS, [$page->slug])), Rule::unique('pages', 'slug')->ignore($page->id)],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
        ]);
        $data['is_published'] = $request->boolean('is_published');

        if ($file = $request->file('banner_image')) {
            if ($page->banner_image) {
                Storage::disk('public')->delete($page->banner_image);
            }
            $data['banner_image'] = $file->store('pages', 'public');
        }

        $page->update($data);

        return back()->with('success', 'Halaman diperbarui.');
    }

    public function destroy(Page $page)
    {
        $page->sections->each(function (PageSection $section) {
            if ($section->media_url) {
                Storage::disk('public')->delete($section->media_url);
            }
        });
        if ($page->banner_image) {
            Storage::disk('public')->delete($page->banner_image);
        }
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman dihapus.');
    }

    public function storeSection(Request $request, Page $page)
    {
        $page->sections()->create($this->sectionData($request));

        return back()->with('success', 'Section ditambahkan.');
    }

    public function editSection(Page $page, PageSection $section)
    {
        abort_unless($section->page_id === $page->id, 404);

        return view('admin.pages.section-edit', ['page' => $page, 'section' => $section]);
    }

    public function updateSection(Request $request, Page $page, PageSection $section)
    {
        abort_unless($section->page_id === $page->id, 404);
        $section->update($this->sectionData($request, $section));

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Section diperbarui.');
    }

    public function destroySection(Page $page, PageSection $section)
    {
        abort_unless($section->page_id === $page->id, 404);
        if ($section->media_url) {
            Storage::disk('public')->delete($section->media_url);
        }
        $section->delete();

        return back()->with('success', 'Section dihapus.');
    }

    private function sectionData(Request $request, ?PageSection $section = null): array
    {
        $data = $request->validate([
            'section_key' => ['required', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'media_url' => ['nullable', 'image', 'max:4096'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'extra_data.icon' => ['nullable', 'string', 'max:100'],
            'extra_data.layout_variant' => ['nullable', 'in:default,image-left,image-right,centered,grid-2,grid-3'],
        ]);
        unset($data['media_url']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        $extra = $section?->extra_data ?? [];
        if ($request->has('extra_data')) {
            $extra['icon'] = $request->input('extra_data.icon') ?: null;
            $extra['layout_variant'] = $request->input('extra_data.layout_variant') ?: 'default';
        }
        $data['extra_data'] = $extra ?: null;

        if ($file = $request->file('media_url')) {
            if ($section?->media_url) {
                Storage::disk('public')->delete($section->media_url);
            }
            $data['media_url'] = $file->store('sections', 'public');
        }

        return $data;
    }
}
