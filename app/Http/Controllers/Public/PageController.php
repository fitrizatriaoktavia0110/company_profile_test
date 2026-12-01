<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Portfolio;
use App\Models\PortfolioCustomer;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'page' => $this->page('beranda'),
            'hero' => $this->hero('beranda'),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'page' => $this->page('tentang'),
            'hero' => $this->hero('tentang'),
        ]);
    }

    public function services(): View
    {
        return view('public.services', [
            'page' => $this->page('layanan'),
            'hero' => $this->hero('layanan'),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function portfolio(): View
    {
        return view('public.portfolio', [
            'page' => $this->page('portofolio'),
            'hero' => $this->hero('portofolio'),
            'products' => Portfolio::where('is_active', true)->orderBy('sort_order')->get(),
            'customers' => PortfolioCustomer::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function career(): View
    {
        return view('public.career', [
            'page' => $this->page('karir'),
            'hero' => $this->hero('karir'),
            'careers' => Career::where('is_active', true)->latest()->get(),
        ]);
    }

    public function contact(): View
    {
        return view('public.contact', [
            'page' => $this->page('kontak'),
            'hero' => $this->hero('kontak'),
        ]);
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:150'],
            'sender_email' => ['required', 'email', 'max:150'],
            'sender_phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($validated + ['status' => 'unread']);

        return back()->with('success', 'Pesan Anda berhasil terkirim. Tim kami akan segera menghubungi Anda.');
    }

    public function show(string $slug): View
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('public.custom-page', [
            'page' => $page,
            'sections' => $page->sections()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    private function page(string $slug): ?Page
    {
        return Page::where('slug', $slug)->where('is_published', true)->first();
    }

    private function hero(string $slug): ?PageSection
    {
        return PageSection::whereHas('page', fn ($query) => $query->where('slug', $slug))
            ->where('section_key', 'hero')
            ->where('is_active', true)
            ->first();
    }
}
