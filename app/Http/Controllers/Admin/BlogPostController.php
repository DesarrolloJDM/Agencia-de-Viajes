<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Http\Requests\StoreBlogPostRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

use Throwable;

class BlogPostController extends Controller
{
    public function index(): View 
    {
        $posts = BlogPost::query()->with('author:id,name,last_name')->latest()->paginate(5);

        return view(
            'admin.blog',
            compact('posts')
        );
    }

    public function indexEntry(): View
    {
        $posts = BlogPost::query()->where('status', 'published')->latest()->paginate(5);
        return view('components.public.blog-entry', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.blog-add');
    }

    public function store(
        StoreBlogPostRequest $request
    ): RedirectResponse {
        $data = $request->validated();
        unset($data['featured_image']);

        $imagePath = $request->file('featured_image')?->store(
            'public/blog'
        );

        $data['featured_image_path'] = $imagePath;
        $data['author_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug(
            $data['title']
        );
        
        if($data['status'] === 'published'){
            $data['published_at'] = now();
        }

        try {
            BlogPost::create($data);
        }catch(Throwable $exception){
            if($imagePath){
                Storage::disk('public')->delete(
                    $imagePath
                );
            }

            throw $exception;            
        }

        return to_route('admin.blog.index')->with(
                'success',
                'El artículo fue creado correctamente.'
            );
    }

    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $number = 2;

        while(
            BlogPost::where('slug', $slug)->exists()
        ){
            $slug = "{$baseSlug}-{$number}";
            $number++;
        }

        return $slug;
    }

    public function edit(BlogPost $post): View
    {
        return view('admin.blog-add', compact('post'));
    }

    public function update(
        StoreBlogPostRequest $request,
        BlogPost $post
    ): RedirectResponse {
        $data = $request->validated();
        unset($data['featured_image']);

        $previousImage = $post->featured_image_path;
        $newImage = null;

        if($request->hasFile('featured_image')){
            $newImage = $request->file('featured_image')->store('blog/featured-images', 'public');

            if($newImage === false){
                throw ValidationException::withMessages([
                    'featured_image' => 'No se pudo guardar la nueva imagen',
                ]);
            }

            $data['featured_image_path'] = $newImage;
        }

        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;

        try{
            $post->update($data);
        }catch(Throwable $exception){
            if($newImage !== null){
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        if($newImage !== null && $previousImage){
            Storage::disk('public')->delete($previousImage);
        }

        return to_route('admin.blog.index')->with('success', 'El artículo se actualizó correctamente');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $imagePath = $post->featured_image_path;
        abort_unless($post->delete(), 500);

        if($imagePath){
            Storage::disk('public')->delete($imagePath);
        }

        return to_route('admin.blog.index')->with('success', 'El artículo se eliminó correctamente');
    }
}
