<div class="blog-actions" data-blog-actions>
    <button type="button" class="blog-action-like {{ !empty($liked) ? 'is-liked' : '' }}" data-like-url="{{ route('blog-like', $blog->id) }}" aria-pressed="{{ !empty($liked) ? 'true' : 'false' }}">
        <i class="fa fa-heart" aria-hidden="true"></i> <span class="like-label">{{ !empty($liked) ? 'Liked' : 'Like' }}</span> <span class="like-count">{{ $like_count ?? 0 }}</span>
    </button>
    <a class="blog-action-comment" href="{{ route('blog-detail', $blog->slug) }}#comments"><i class="fa fa-comment-o" aria-hidden="true"></i> Comment</a>
    <button type="button" class="blog-action-share" data-share-url="{{ route('blog-detail', $blog->slug) }}" data-share-title="{{ $blog->heading }}"><i class="fa fa-share-alt" aria-hidden="true"></i> Share</button>
</div>
