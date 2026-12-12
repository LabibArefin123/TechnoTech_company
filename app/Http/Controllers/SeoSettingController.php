<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeoSetting;

class SeoSettingController extends Controller
{
    public function index()
    {
        $seo = SeoSetting::first();

        return view('backend.seo_section.index', compact('seo'));
    }

    public function edit()
    {
        $seo = SeoSetting::first();

        return view('backend.seo_section.edit', compact('seo'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:1000',
            'meta_keywords' => 'nullable|string|max:1000',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:1000',
        ]);

        $seo = SeoSetting::first() ?? new SeoSetting();

        $seo->fill($validated);
        $seo->save();

        return redirect()
            ->route('seo.index')
            ->with('success', 'SEO Updated Successfully');
    }
}
