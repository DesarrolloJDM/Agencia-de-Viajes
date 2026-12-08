<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class PublicBlogController extends Controller
{
    public function index(): View
    {
        $posts = $this->published()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(3);

        $otherPosts = $this->published()->inRandomOrder()->limit(3)->get();

        return view('public.blog-list', compact('posts', 'otherPosts'));
    }

    public function show(int $id): View
    {
        $post = $this->published()->with('author')->findOrFail($id);

        $otherPosts = $this->published()
            ->where('id', '<>', $post->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        $previousPost = $this->adjacent($post, older: true);
        $nextPost = $this->adjacent($post, older: false);

        $sanitizer = new HtmlSanitizer(
            (new HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->withMaxInputLength(1_000_000)
        );

        $articleHtml = $sanitizer->sanitize((string) $post->content);

        return view('public.blog', compact(
            'post', 'otherPosts', 'previousPost', 'nextPost', 'articleHtml',
        ));
    }

    private function published(): Builder
    {
        return BlogPost::query()
            ->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    private function adjacent(BlogPost $post, bool $older): ?BlogPost
    {
        $operator = $older ? '<' : '>';
        $direction = $older ? 'desc' : 'asc';

        return $this->published()
            ->where(function (Builder $query) use ($post, $operator): void {
                $query->where('published_at', $operator, $post->published_at)
                    ->orWhere(function (Builder $tie) use ($post, $operator): void {
                        $tie->where('published_at', $post->published_at)
                            ->where('id', $operator, $post->id);
                    });
            })
            ->orderBy('published_at', $direction)
            ->orderBy('id', $direction)
            ->first();
    }
}