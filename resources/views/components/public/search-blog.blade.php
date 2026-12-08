@props(['posts'])

@if ($posts->isNotEmpty())
    <div class="widget">
        <h3 class="widget_title">Otros artículos</h3>

        <div class="recent-post-wrap">
            @foreach ($posts as $item)
                <div class="recent-post">
                    <div class="media-img">
                        <a href="{{ route('blog.show', $item->id) }}">
                            <x-public.blog-image :post="$item" variant="sidebar" />
                        </a>
                    </div>

                    <div class="media-body">
                        <h4 class="post-title">
                            <a class="text-inherit" href="{{ route('blog.show', $item->id) }}">
                                {{ $item->title }}
                            </a>
                        </h4>

                        <div class="recent-post-meta">
                            <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                            {{ $item->published_at->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif