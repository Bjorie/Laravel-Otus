<?php

namespace App\Http\Controllers\My;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $pages = $request->user()
            ->pages()
            ->latest()
            ->paginate(10);

        return view('my.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('my.pages.create');
    }

    public function store(StorePageRequest $request)
    {
        $request->user()
            ->pages()
            ->create($request->validated());

        return redirect()
            ->route('my.pages.index')
            ->with('success', 'Страница успешно создана.');
    }

    public function edit(Page $page)
    {
        Gate::authorize('update', $page);

        return view('my.pages.edit', compact('page'));
    }

    public function update(
        UpdatePageRequest $request,
        Page $page
    ) {
        Gate::authorize('update', $page);

        $page->update($request->validated());

        return redirect()
            ->route('my.pages.index')
            ->with('success', 'Страница успешно обновлена.');
    }

    public function destroy(Page $page)
    {
        Gate::authorize('delete', $page);

        $page->delete();

        return redirect()
            ->route('my.pages.index')
            ->with('success', 'Страница успешно удалена.');
    }
}