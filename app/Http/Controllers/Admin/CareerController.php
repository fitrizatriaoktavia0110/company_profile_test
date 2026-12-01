<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CareerController extends Controller
{
    public function index()
    {
        return view('admin.careers.index', ['careers' => Career::orderByDesc('created_at')->get()]);
    }

    public function create()
    {
        return view('admin.careers.create', ['career' => new Career]);
    }

    public function store(Request $request)
    {
        Career::create($this->careerData($request) + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.careers.index')->with('success', 'Lowongan ditambahkan.');
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', ['career' => $career]);
    }

    public function update(Request $request, Career $career)
    {
        $career->update($this->careerData($request, $career));

        return redirect()->route('admin.careers.index')->with('success', 'Lowongan diperbarui.');
    }

    public function destroy(Career $career)
    {
        $career->delete();

        return redirect()->route('admin.careers.index')->with('success', 'Lowongan dihapus.');
    }

    private function careerData(Request $request, ?Career $career = null): array
    {
        $request->merge(['slug' => $request->input('slug') ?: Str::slug($request->input('title'))]);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:150', Rule::unique('careers', 'slug')->ignore($career?->id)],
            'department' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:150'],
            'employment_type' => ['required', Rule::in(['Full-time', 'Part-time', 'Contract', 'Internship', 'Freelance'])],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'benefits' => ['nullable', 'string'],
            'application_email' => ['nullable', 'email', 'max:150'],
            'application_url' => ['nullable', 'url', 'max:255'],
            'deadline' => ['nullable', 'date'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
