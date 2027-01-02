<?php



namespace App\Http\Controllers;



use App;

use App\Seo;

use App\Job;

use App\Company;

use App\FunctionalArea;

use App\Country;

use App\Video;

use App\Industry;

use App\Testimonial;

use App\Slider;

use App\Blog;

use App\Blog_category;

use Illuminate\Http\Request;

use App\Total_jobs;

use Redirect;

use App\Traits\CompanyTrait;

use App\Traits\FunctionalAreaTrait;

use App\Traits\CityTrait;

use App\Traits\JobTrait;

use App\Traits\Active;

use App\Helpers\DataArrayHelper;

use App\Traits\Lang;

use DB;

use Cache;

use Session;



class BlogController extends Controller

{



    //use CompanyTrait;

    //use FunctionalAreaTrait;

    // use CityTrait;

    //use JobTrait;

     use Lang;



    /**

     * Create a new controller instance.

     *

     * @return void

     */

    public function __construct()

    {

        //$this->middleware('auth');

    }



    /**

     * Show the application dashboard.

     *

     * @return \Illuminate\Http\Response

     */

    public function index()

    {

        $data['blogs'] = Blog::orderBy('id', 'DESC')->where('lang', 'like', \App::getLocale())->paginate(10);

        $data['categories'] = Blog_category::get();

        return view('blog')->with($data);

    }



    public function details($slug)

    {

        $data['blog'] = Blog::where('slug', $slug)->where('lang', \App::getLocale())->first();
        abort_unless($data['blog'], 404);

        $data['blog_categories'] = Blog_category::get();

		$data['categories'] = Blog_category::get();
        $data['comments'] = DB::table('blog_comments')->where('blog_id', $data['blog']->id)->whereNull('parent_id')->orderBy('created_at')->get();
        foreach ($data['comments'] as $comment) {
            $comment->replies = DB::table('blog_comments')->where('parent_id', $comment->id)->orderBy('created_at')->get();
        }
        $data['like_count'] = DB::table('blog_reactions')->where('blog_id', $data['blog']->id)->count();
        $data['liked'] = DB::table('blog_reactions')->where('blog_id', $data['blog']->id)->where('visitor_key', session()->getId())->exists();

         $data['seo'] = (object) array(

                    'seo_title' => $data['blog']->meta_title,

                    'seo_description' => $data['blog']->meta_keywords,

                    'seo_keywords' => $data['blog']->meta_descriptions,

                    'seo_other' => ''

        );

        return view('blog_detail')->with($data);

    }

    public function comment(Request $request, $blogId)
    {
        $blog = Blog::findOrFail($blogId);
        $validated = $request->validate([
            'name' => auth()->check() ? 'nullable|string|max:120' : 'required|string|max:120',
            'email' => 'nullable|email|max:190',
            'body' => 'required|string|min:2|max:2000',
            'parent_id' => 'nullable|integer|exists:blog_comments,id',
        ]);

        if (!empty($validated['parent_id'])) {
            $parent = DB::table('blog_comments')->where('id', $validated['parent_id'])->where('blog_id', $blog->id)->first();
            if (!$parent || $parent->parent_id !== null) {
                return back()->withErrors(['parent_id' => 'Replies must be attached to a comment on this article.']);
            }
        }

        DB::table('blog_comments')->insert([
            'blog_id' => $blog->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'user_id' => auth()->id(),
            'name' => auth()->user()->name ?? ($validated['name'] ?? 'Member'),
            'email' => auth()->user()->email ?? ($validated['email'] ?? null),
            'body' => $validated['body'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('blog-detail', $blog->slug)->with('blog_comment_added', true)->withFragment('comments');
    }

    public function like(Request $request, $blogId)
    {
        $blog = Blog::findOrFail($blogId);
        $visitorKey = $request->session()->getId();
        $reaction = DB::table('blog_reactions')->where('blog_id', $blog->id)->where('visitor_key', $visitorKey);

        if ($reaction->exists()) {
            $reaction->delete();
            $liked = false;
        } else {
            DB::table('blog_reactions')->insertOrIgnore([
                'blog_id' => $blog->id,
                'visitor_key' => $visitorKey,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $liked = true;
        }

        return response()->json(['liked' => $liked, 'count' => DB::table('blog_reactions')->where('blog_id', $blog->id)->count()]);
    }

    public function categories($slug)

    {

        $category = Blog_category::where('slug', $slug)->first();

        $data['category'] = $category;

        $data['blogs_categories'] = Blog_category::get();

        $data['blogs'] = Blog::whereRaw("FIND_IN_SET('$category->id',cate_id)")->where('lang', 'like', \App::getLocale())->orderBy('id', 'DESC')->paginate(10);

        return view('blog_categories_details')->with($data);

    }

    public function search(Request $request)

    { 

        $data['serach_result'] = $request->get('search');

        $data['blogs'] =Blog::where('heading', 'like', $request->get('search'))

                ->orWhere('content', 'like','%' . $request->get('search') . '%')->where('lang', 'like', \App::getLocale())

                ->paginate(1);

        $data['categories'] = Blog_category::get();

        return view('blog_search')->with($data);

    }

}
