<?php

namespace App\Laravel\Controllers\Backoffice\CMS;

use App\Laravel\Controllers\Backoffice\Controller;
use App\Laravel\Models\Article;
use App\Laravel\Requests\PageRequest;

class ArticlesController extends Controller
{
    public function index(PageRequest $request)
    {
        $query = Article::with('user')->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $this->data['articles'] = $query->paginate(10)->withQueryString();

        $this->data['page_title'] = 'Article Management | Backoffice';

        return view('backoffice.cms.articles', $this->data);
    }

    public function toggleActive(PageRequest $request, $id)
    {
        $article = Article::findOrFail($id);

        $article->is_active = !$article->is_active;
        $article->save();

        return redirect()
            ->back()
            ->with('notification-status', 'success')
            ->with(
                'notification-msg',
                $article->is_active
                    ? 'Article has been activated.'
                    : 'Article has been deactivated.'
            );
    }

    public function toggleFeatured(PageRequest $request, $id)
    {
        $article = Article::findOrFail($id);

        $article->is_featured = !$article->is_featured;
        $article->save();

        return redirect()
            ->back()
            ->with('notification-status', 'success')
            ->with(
                'notification-msg',
                $article->is_featured
                    ? 'Article added to Featured.'
                    : 'Article removed from Featured.'
            );
    }

    public function toggleEditorPick(PageRequest $request, $id)
    {
        $article = Article::findOrFail($id);

        $article->is_editor_pick = !$article->is_editor_pick;
        $article->save();

        return redirect()
            ->back()
            ->with('notification-status', 'success')
            ->with(
                'notification-msg',
                $article->is_editor_pick
                    ? 'Article added to Editor\'s Choice.'
                    : 'Article removed from Editor\'s Choice.'
            );
    }
}