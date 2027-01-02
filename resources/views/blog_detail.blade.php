@extends('layouts.app')
@section('content')
@include('includes.header')
@if($blog)
<main class="article-page">
    <div class="container article-container">
        <nav class="article-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('index') }}">Home</a><span>/</span><a href="{{ route('blogs') }}">Career resources</a><span>/</span><span>{{ \Illuminate\Support\Str::limit($blog->heading, 48) }}</span></nav>
        @php
            $categoryIds = array_filter(explode(',', (string) $blog->cate_id));
            $articleCategories = DB::table('blog_categories')->whereIn('id', $categoryIds)->get();
        @endphp
        <div class="article-layout">
            <article class="article-main">
                <header class="article-heading">
                    @if($articleCategories->isNotEmpty())<div class="article-category-list">@foreach($articleCategories as $category)<a href="{{ url('/blog/category/'.$category->slug) }}">{{ $category->heading }}</a>@endforeach</div>@endif
                    <h1>{{ $blog->heading }}</h1>
                    <div class="article-byline"><span><i class="fa fa-calendar" aria-hidden="true"></i> {{ optional($blog->created_at)->format('M j, Y') }}</span><span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ max(1, ceil(str_word_count(strip_tags($blog->content)) / 220)) }} min read</span></div>
                    @include('includes.blog_actions', ['blog' => $blog, 'like_count' => $like_count, 'liked' => $liked])
                </header>
                @if($blog->image)<div class="article-cover">{{ $blog->printBlogImage(1200, 650) }}</div>@endif
                <div class="article-copy">{!! $blog->content !!}</div>
                <div class="article-bottom-actions">@include('includes.blog_actions', ['blog' => $blog, 'like_count' => $like_count, 'liked' => $liked])</div>

                <section class="comments-panel" id="comments" aria-labelledby="comments-heading">
                    <div class="comments-heading"><div><span class="article-eyebrow">JOIN THE CONVERSATION</span><h2 id="comments-heading">Comments <span>{{ $comments->count() }}</span></h2></div></div>
                    @if(session('blog_comment_added'))<div class="comment-success" role="status">Your comment has been posted.</div>@endif
                    @if($errors->any())<div class="comment-error" role="alert">{{ $errors->first() }}</div>@endif
                    @forelse($comments as $comment)
                        <div class="comment-item">
                            <div class="comment-avatar" aria-hidden="true">{{ strtoupper(substr($comment->name, 0, 1)) }}</div>
                            <div class="comment-content"><div class="comment-meta"><strong>{{ $comment->name }}</strong><time>{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</time></div><p>{{ $comment->body }}</p><button type="button" class="reply-link" data-reply-to="{{ $comment->id }}" data-reply-name="{{ $comment->name }}">Reply</button>
                                @foreach($comment->replies as $reply)<div class="comment-reply"><div class="comment-avatar" aria-hidden="true">{{ strtoupper(substr($reply->name, 0, 1)) }}</div><div><div class="comment-meta"><strong>{{ $reply->name }}</strong><time>{{ \Carbon\Carbon::parse($reply->created_at)->diffForHumans() }}</time></div><p>{{ $reply->body }}</p></div></div>@endforeach
                            </div>
                        </div>
                    @empty
                        <p class="no-comments">No comments yet. Share a thought to start the conversation.</p>
                    @endforelse
                    <form class="comment-form" method="POST" action="{{ route('blog-comment', $blog->id) }}">
                        @csrf
                        <input type="hidden" name="parent_id" id="comment-parent-id" value="">
                        <div id="replying-to" class="replying-to" hidden>Replying to <span></span><button type="button" data-cancel-reply aria-label="Cancel reply">×</button></div>
                        @guest
                        <div class="comment-identity"><label>Your name<input name="name" value="{{ old('name') }}" maxlength="120" required autocomplete="name"></label><label>Email <span>(optional)</span><input type="email" name="email" value="{{ old('email') }}" maxlength="190" autocomplete="email"></label></div>
                        @endguest
                        <label for="comment-body">Your comment</label><textarea id="comment-body" name="body" rows="4" maxlength="2000" required placeholder="Add to the conversation…">{{ old('body') }}</textarea>
                        <div class="comment-form-footer"><small>Be kind and keep it constructive.</small><button type="submit" class="comment-submit">Post comment <i class="fa fa-arrow-right" aria-hidden="true"></i></button></div>
                    </form>
                </section>
            </article>
            <aside class="article-sidebar">
                <div class="article-sidebar-card"><span class="article-eyebrow">EXPLORE</span><h2>More career insights</h2><p>Browse practical guidance for your next career move.</p><a class="sidebar-button" href="{{ route('blogs') }}">All articles <i class="fa fa-arrow-right" aria-hidden="true"></i></a></div>
                <div class="article-sidebar-card"><h3>Topics</h3><ul class="article-topics">@foreach($categories as $category)<li><a href="{{ url('/blog/category/'.$category->slug) }}">{{ $category->heading }}<i class="fa fa-angle-right" aria-hidden="true"></i></a></li>@endforeach</ul></div>
                <div class="article-sidebar-card"><h3>Find your next role</h3><p>Put your new ideas into action and explore open opportunities.</p><a class="sidebar-button" href="{{ route('job.list') }}">Browse jobs <i class="fa fa-arrow-right" aria-hidden="true"></i></a></div>
            </aside>
        </div>
    </div>
</main>
@endif
@include('includes.footer')
@endsection
@push('styles')
<style>
.article-page{background:#f7f8fc;padding:28px 0 76px;color:#17213c}.article-container{max-width:1180px}.article-breadcrumb{display:flex;gap:10px;align-items:center;color:#7a8499;font-size:13px;margin-bottom:24px;flex-wrap:wrap}.article-breadcrumb a{color:#5b31c8}.article-layout{display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:28px;align-items:start}.article-main,.article-sidebar-card{background:#fff;border:1px solid #e8e9f2;border-radius:18px;box-shadow:0 10px 28px rgba(28,32,66,.045)}.article-main{padding:clamp(22px,4vw,48px)}.article-heading h1{font-size:clamp(30px,4.4vw,48px);line-height:1.12;letter-spacing:-.035em;color:#11182e;margin:16px 0}.article-category-list{display:flex;gap:8px;flex-wrap:wrap}.article-category-list a{background:#f1ebff;color:#6127ce;padding:7px 12px;border-radius:100px;font-size:12px;font-weight:700}.article-byline{display:flex;gap:18px;color:#68738a;font-size:13px}.article-byline i{color:#6534ce;margin-right:5px}.blog-actions{display:flex;gap:9px;flex-wrap:wrap;margin-top:20px}.blog-actions button,.blog-actions a{display:inline-flex;align-items:center;gap:7px;border:1px solid #e5e4ef;background:#fff;color:#303951;border-radius:10px;padding:9px 13px;font-size:13px;font-weight:650;text-decoration:none;cursor:pointer;transition:.2s}.blog-actions button:hover,.blog-actions a:hover{border-color:#bba8ed;color:#5928c1}.blog-actions .is-liked{background:#fff2f3;color:#d83a5a;border-color:#ffd4dc}.blog-action-like .fa{color:#d83a5a}.article-cover{margin:24px 0 30px;border-radius:14px;overflow:hidden;background:#f1eef9}.article-cover img{display:block;width:100%;height:auto;max-height:520px;object-fit:cover}.article-copy{font-size:16px;line-height:1.85;color:#39445a;overflow-wrap:anywhere}.article-copy h2,.article-copy h3{color:#17213c;line-height:1.3;margin:1.7em 0 .65em}.article-copy img,.article-copy iframe{max-width:100%;border-radius:10px}.article-copy a{color:#602ac9;text-decoration:underline;text-underline-offset:3px}.article-copy blockquote{border-left:4px solid #7444d2;background:#f8f5ff;margin:24px 0;padding:18px 22px;border-radius:0 12px 12px 0}.article-bottom-actions{border-top:1px solid #ececf3;margin-top:30px;padding-top:18px}.article-sidebar{display:grid;gap:16px;position:sticky;top:24px}.article-sidebar-card{padding:22px}.article-sidebar-card h2,.article-sidebar-card h3{color:#17213c;margin:8px 0;font-size:19px}.article-sidebar-card p{font-size:14px;line-height:1.65;color:#69748a}.article-eyebrow{font-size:10px;letter-spacing:.13em;font-weight:800;color:#6532c7}.sidebar-button,.comment-submit{display:inline-flex;align-items:center;gap:9px;border:0;border-radius:10px;background:#6028c8;color:white;padding:11px 15px;font-size:13px;font-weight:700;text-decoration:none}.sidebar-button:hover,.comment-submit:hover{color:#fff;background:#4e1eb0}.article-topics{padding:0;list-style:none;margin:14px 0 0}.article-topics li+li{border-top:1px solid #eeeef4}.article-topics a{display:flex;justify-content:space-between;gap:12px;padding:11px 0;color:#44506a;text-decoration:none;font-size:13px}.article-topics a:hover{color:#632cc9}.comments-panel{margin-top:38px;padding-top:30px;border-top:1px solid #ececf3}.comments-heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}.comments-heading h2{font-size:25px;margin:6px 0;color:#17213c}.comments-heading h2 span{font-size:13px;background:#f1edfb;color:#642ac7;border-radius:30px;padding:4px 9px;vertical-align:middle}.comment-item{display:flex;gap:13px;padding:20px 0;border-bottom:1px solid #f0f0f5}.comment-avatar{display:grid;place-items:center;flex:0 0 40px;height:40px;border-radius:50%;background:#eee7ff;color:#5e2bc1;font-weight:800}.comment-content{flex:1;min-width:0}.comment-meta{display:flex;align-items:center;gap:10px;flex-wrap:wrap}.comment-meta strong{color:#202a42;font-size:14px}.comment-meta time{font-size:12px;color:#9299a8}.comment-content p,.comment-reply p{margin:7px 0;color:#4d586e;line-height:1.6;white-space:pre-wrap;overflow-wrap:anywhere}.reply-link{border:0;background:none;color:#6028c8;font-weight:700;padding:4px 0;cursor:pointer}.comment-reply{display:flex;gap:11px;margin:14px 0 0 10px;padding:14px;background:#faf9fd;border-radius:12px}.comment-reply .comment-avatar{flex-basis:32px;height:32px;font-size:12px}.no-comments{padding:18px 0;color:#707b91}.comment-form{margin-top:22px;padding:20px;background:#f8f7fb;border:1px solid #eeedf4;border-radius:14px}.comment-form label{display:block;color:#26314a;font-size:13px;font-weight:700;margin-bottom:7px}.comment-form textarea,.comment-identity input{box-sizing:border-box;width:100%;border:1px solid #dedfea;border-radius:9px;padding:11px 12px;background:white;color:#24304a;font:inherit;font-size:14px;outline:none}.comment-form textarea:focus,.comment-identity input:focus{border-color:#7748d5;box-shadow:0 0 0 3px rgba(119,72,213,.13)}.comment-identity{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:13px}.comment-identity label span{font-weight:400;color:#8b91a0}.comment-form-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:12px}.comment-form-footer small{color:#80899b}.comment-success,.comment-error{border-radius:9px;padding:11px 13px;margin:13px 0;font-size:14px}.comment-success{background:#e8fbf1;color:#18734c}.comment-error{background:#fff0f1;color:#a82e45}.replying-to{margin-bottom:12px;color:#535e73;font-size:13px}.replying-to button{margin-left:8px;border:0;background:none;color:#6028c8;font-size:18px;cursor:pointer}@media(max-width:991px){.article-layout{grid-template-columns:minmax(0,1fr) 250px;gap:18px}.article-sidebar-card{padding:18px}}@media(max-width:767px){.article-page{padding-top:18px}.article-layout{grid-template-columns:1fr}.article-sidebar{position:static;grid-template-columns:1fr 1fr}.article-sidebar-card:first-child{grid-column:1/-1}.article-main{padding:22px}.article-heading h1{font-size:32px}}@media(max-width:520px){.article-sidebar{grid-template-columns:1fr}.article-sidebar-card:first-child{grid-column:auto}.comment-identity{grid-template-columns:1fr}.comment-form-footer{align-items:flex-start;flex-direction:column}.article-byline{gap:10px;flex-wrap:wrap}}
</style>
@endpush
@push('scripts')
@include('includes.blog_interactions_script')
@include('includes.immediate_available_btn')
@endpush
