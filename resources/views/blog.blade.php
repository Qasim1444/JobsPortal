@extends('layouts.app')
@section('content')
<!-- Header start -->
@include('includes.header')
<!-- Header end -->
<!-- Inner Page Title start -->
@include('includes.inner_page_title', ['page_title'=>__('Blog')])
<!-- Inner Page Title end -->

<div class="listpgWraper">
<section id="blog-content">
    <div class="container">

        <!-- Blog start -->
        <div class="row">
            <div class="col-lg-9">
                <!-- Blog List start -->
                <div class="blogwrapper">
                    <ul class="blogList row">
                        @if(null!==($blogs))
                        <?php
                        $count = 1;
                        ?>
                        @foreach($blogs as $blog)
                        <?php
                        $cate_ids = explode(",", $blog->cate_id);
                        $data = DB::table('blog_categories')->whereIn('id', $cate_ids)->get();
                        $cate_array = array();
                        foreach ($data as $cat) {
                            $cate_array[] = "<a href='" . url('/blog/category/') . "/" . $cat->slug . "'>$cat->heading</a>";
                        }
                        $like_count = DB::table('blog_reactions')->where('blog_id', $blog->id)->count();
                        $liked = DB::table('blog_reactions')->where('blog_id', $blog->id)->where('visitor_key', session()->getId())->exists();
                        ?>
                        <li class="col-lg-6">
                            <div class="bloginner">
                                <div class="postimg">{{$blog->printBlogImage()}}</div>

                                <div class="post-header">
                                    <h4><a href="{{route('blog-detail',$blog->slug)}}">{{$blog->heading}}</a></h4>
                                    <div class="postmeta">Category : {!!implode(', ',$cate_array)!!}
                                    </div>
                                </div>
                                <p>{!! \Illuminate\Support\Str::limit($blog->content, $limit = 150, $end = '...') !!}</p>
                                @include('includes.blog_actions', ['blog' => $blog, 'like_count' => $like_count, 'liked' => $liked])

                            </div>
                        </li>

                        
                        <?php $count++; ?>
                        @endforeach
                        @endif

                    </ul>
                </div>

                <!-- Pagination -->
                <div class="pagiWrap">
                    <nav aria-label="Page navigation example">
                        @if(isset($blogs) && count($blogs))
                        {{ $blogs->appends(request()->query())->links() }} @endif
                    </nav>
                </div>
            </div>
			 <div class="col-lg-3">
				 
				 <div class="blogsidebar"> 
          <!-- Search -->
          <div class="widget mb-5">
            <h5 class="widget-title">Search</h5>
            <div class="search">
              <form action="{{route('blog-search')}}" method="GET">
                <input type="text" class="form-control" placeholder="Search" name="search">
                <button type="submit" class="btn"><i class="fa fa-search"></i></button>
              </form>
            </div>
          </div>
          <!-- Categories -->
          @if(null!==($categories))
          <div class="widget">
            <h5 class="widget-title">Categories</h5>
            <ul class="categories">
            @foreach($categories as $category)
              <li><a href="{{url('/blog/category/').'/'.$category->slug}}">{{$category->heading}}</a></li>
            @endforeach
            </ul>
          </div>
          @endif
        </div>
			</div>
        </div>
		<div class="py-5"></div>
    </div>
</section>

</div>


@include('includes.footer')
@endsection
@push('styles')
<style>
#blog-content .bloginner{height:100%;padding:0 0 18px;background:#fff;border:1px solid #e8e9f2;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(28,32,66,.045)}#blog-content .blogList{row-gap:22px}#blog-content .bloginner .postimg{overflow:hidden;background:#f2eff9}#blog-content .bloginner .postimg img{width:100%;height:220px;object-fit:cover;display:block}#blog-content .bloginner .post-header,#blog-content .bloginner>p,#blog-content .bloginner>.blog-actions{margin-left:18px;margin-right:18px}#blog-content .bloginner .post-header{margin-top:18px}#blog-content .bloginner .post-header h4{font-size:19px;line-height:1.35}#blog-content .bloginner .post-header h4 a{color:#17213c}#blog-content .bloginner>p{color:#68738a;line-height:1.65;margin-top:12px}#blog-content .blog-actions{margin-top:16px}.blogsidebar .widget{background:#fff;border:1px solid #e8e9f2;border-radius:14px;padding:18px}
</style>
@endpush
@push('scripts')
@include('includes.blog_interactions_script')
@endpush
@push('styles')
<style>
.plus-minus-input {
    -webkit-align-items: center;
    -ms-flex-align: center;
    align-items: center;
}

.plus-minus-input .input-group-field {
    text-align: center;
    margin-left: 0.5rem;
    margin-right: 0.5rem;
    padding: 0rem;
}

.plus-minus-input .input-group-field::-webkit-inner-spin-button,
.plus-minus-input .input-group-field ::-webkit-outer-spin-button {
    -webkit-appearance: none;
    appearance: none;
}

.plus-minus-input .input-group-button .circle {
    border-radius: 50%;
    padding: 0.25em 0.8em;
}
</style>
@endpush
@push('scripts')
@include('includes.immediate_available_btn')
<script>
</script>
@endpush
