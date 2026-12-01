<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioCustomerController extends Controller
{
    public function index()
    {
        return view('admin.portfolios.customers', ['customers' => PortfolioCustomer::orderBy('sort_order')->get()]);
    }

    public function store(Request $request)
    {
        PortfolioCustomer::create($this->validated($request));

        return back()->with('success', 'Pelanggan ditambahkan.');
    }

    public function update(Request $request, PortfolioCustomer $customer)
    {
        $customer->update($this->validated($request));

        return back()->with('success', 'Pelanggan diperbarui.');
    }

    public function destroy(PortfolioCustomer $customer)
    {
        if ($customer->logo) {
            Storage::disk('public')->delete($customer->logo);
        }
        $customer->delete();

        return back()->with('success', 'Pelanggan dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'logo' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['logo'] = $data['logo'] ?? '';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
