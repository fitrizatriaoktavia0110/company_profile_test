<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('admin.portfolios.index', ['portfolios' => Portfolio::with('service')->orderBy('sort_order')->get()]);
    }

    public function create()
    {
        return view('admin.portfolios.create', [
            'portfolio' => new Portfolio,
            'services' => Service::orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        Portfolio::create($this->portfolioData($request));

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.edit', [
            'portfolio' => $portfolio,
            'services' => Service::orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $portfolio->update($this->portfolioData($request, $portfolio));

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->thumbnail) {
            Storage::disk('public')->delete($portfolio->thumbnail);
        }
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', 'Portofolio dihapus.');
    }

    private function portfolioData(Request $request, ?Portfolio $portfolio = null): array
    {
        $request->merge(['slug' => $request->input('slug') ?: Str::slug($request->input('title'))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('portfolios', 'slug')->ignore($portfolio?->id)],
            'service_id' => ['nullable', 'exists:services,id'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:4096'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'completion_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        unset($data['thumbnail']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        if ($file = $request->file('thumbnail')) {
            if ($portfolio?->thumbnail) {
                Storage::disk('public')->delete($portfolio->thumbnail);
            }
            $data['thumbnail'] = $file->store('portfolios', 'public');
        }

        return $data;
    }
}
