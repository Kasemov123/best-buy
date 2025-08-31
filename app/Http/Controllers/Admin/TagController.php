<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::latest()->paginate(10);
        $trashedCount = Tag::onlyTrashed()->count();
        return view('admin.tags.index', compact('tags', 'trashedCount'));
    }

    public function create()
    {
        return view('admin.tags.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags',
        ]);

        Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'Tag created successfully.');
    }

    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
        ]);

        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return redirect()->route('admin.tags.index')->with('success', 'Tag updated successfully.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('success', 'Tag moved to trash successfully.');
    }

    public function trashed()
    {
        $tags = Tag::onlyTrashed()->latest()->paginate(10);
        return view('admin.tags.trashed', compact('tags'));
    }

    public function restore($id)
    {
        Tag::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('admin.tags.trashed')->with('success', 'Tag restored successfully.');
    }

    public function forceDelete($id)
    {
        Tag::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('admin.tags.trashed')->with('success', 'Tag permanently deleted.');
    }
}