<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Validation\ValidationException;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; 
use App\Models\Post; 
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BlogController extends Controller
{
  public function showBlogList()
{
     
    $featuredPosts = DB::table('blogs')
        ->where('status', 'published')  
        ->where('featured', 'yes')
        ->orderBy('created_at', 'desc')
        ->take(2)  
        ->get();

     
    $recentPosts = DB::table('blogs')
        ->where('status', 'published')
        ->orderBy('created_at', 'desc')
        ->paginate(2);  

    
    $sidebarRecentPosts = DB::table('blogs')
        ->where('status', 'published')
        ->orderBy('created_at', 'desc')
        ->take(3)
        ->get();

    return view('website.bloglist', [
        'featuredPosts' => $featuredPosts,
        'recentPosts' => $recentPosts,
        'sidebarRecentPosts' => $sidebarRecentPosts
    ]);
}


public function upload(Request $request)
{
    try {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10440'
        ]);

        $file = $request->file('file');
        $filename = 'blog_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('blog_images', $filename, 'public');
        
        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => Storage::url($path)
        ]);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'error' => $e->validator->errors()->first()
        ], 422);
    } catch (\Exception $e) {
        Log::error('Image upload failed: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'error' => 'Failed to upload image. Please try again.'
        ], 500);
    }
}

public function store(Request $request)
{
    try {
        $validated = $request->validate([
            'tag' => 'required|string|max:255',
            'title' => 'required|string|max:255', 
            'description' => 'required|string|max:500',
            'keywords' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', 
        ]);

       
        $thumbnailFile = $request->file('thumbnail');
        $thumbnailFilename = 'thumb_' . time() . '_' . uniqid() . '.' . $thumbnailFile->getClientOriginalExtension();
        $thumbnailPath = $thumbnailFile->storeAs('blog_thumbnails', $thumbnailFilename, 'public');
        
        
        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug;
        $counter = 1;
        
        while (Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        
        $post = Post::create([
            'tag' => $validated['tag'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'keywords' => $validated['keywords'],
            'content' => $validated['content'],
            'author' => $validated['author'],
            'thumbnail' => $thumbnailPath,
            'slug' => $slug,
            'status' => $request->status,   
            'featured' => $request->featured  
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Post created successfully!'
        ]);

    } catch (ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $e->validator->errors()
        ], 422);
        
    } catch (\Exception $e) {
        Log::error('Post creation failed: ' . $e->getMessage(), [
            'user_id' => auth()->id(),
            'request_data' => $request->except(['thumbnail', 'content'])
        ]);
         
        if (isset($thumbnailPath) && Storage::disk('public')->exists($thumbnailPath)) {
            Storage::disk('public')->delete($thumbnailPath);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to create post. Please try again.',
            'error' => config('app.debug') ? $e->getMessage() : 'An unexpected error occurred'
        ], 500);
    }
}


 
public function show($slug)
{
    $post = Post::where('slug', $slug)->firstOrFail();
    $sidebarRecentPosts = Post::where('status', 'published')
    ->orderBy('created_at', 'desc')
    ->take(3)
    ->get();
    $meta = [
        'title' => $post->title . ' - Go Ridez',
        'description' => $post->description ?? Str::limit(strip_tags($post->content), 160),
        'ogImage' => $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/logo.png')
    ];

    return view('website.singleblogpost', compact('post', 'sidebarRecentPosts', 'meta'));
}




public function showBlogLists(){
        return view('admin.bloglist');
}

  public function fetchBlogList(Request $request)
    {
        $query = DB::table('blogs')
            ->select([
                'id',
                'title',
                'status',
                'slug',
                'created_at', 
            ]);

        return DataTables::of($query)
            ->addColumn('status_badge', function ($blog) {
                $statusClass = match($blog->status) {
                    'published' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                    'draft' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                    'archived' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                    default => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300'
                };
                
                return '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $statusClass . '">' 
                    . ucfirst($blog->status) . 
                    '</span>';
            })
            ->editColumn('created_at', function ($blog) {
                return Carbon::parse($blog->created_at)->format('M d, Y');
            })
            ->editColumn('title', function ($blog) {
                return '<div class="font-medium text-gray-900 dark:text-white">' . 
                    htmlspecialchars($blog->title) . 
                    '</div>';
            })
            ->addColumn('action', function($blog) {
              

                return '<div class="flex justify-center items-center gap-2">
                            <a target="_blank"  href="'.route('blogpost.show', ['post' => $blog->slug]).'"  class="edit-user-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-orange-500 text-white rounded-lg">
                            <i class="fa-regular fa-telescope"></i>
                          </a> 

                            <a  href="'.route('admin.blogpost.edit', ['id' => $blog->id]).'"  class="edit-user-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-blue-500 text-white rounded-lg">
                            <i class="fa-regular fa-pen-to-square"></i>
                          </a> 
                            <button id="'.$blog->id.'" class="delete-blog-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-red-500 text-white rounded-lg">
                          <i class="fa-regular fa-trash-can"></i>
                        </button> 
                        </div>';
            })
            ->filterColumn('status', function($query, $keyword) {
                $query->where('status', 'like', "%{$keyword}%");
            })
            ->filterColumn('title', function($query, $keyword) {
                $query->where('title', 'like', "%{$keyword}%");
            })
            ->orderColumn('created_at', function ($query, $order) {
                $query->orderBy('created_at', $order);
            })
            ->rawColumns(['status_badge', 'title', 'action'])
            ->make(true);
    }


    public function editBlogShow( $id)
    {
         $blog = DB::table('blogs')
                 ->where('id', $id)
                 ->first();
         
        if (!$blog) {
            abort(404, 'Blog post not found');
        }
        
        return view('admin.editblog',compact('blog'));
    }




 public function updateBLog(Request $request)
    {
        try {
            $validated = $request->validate([
                'tag' => 'required|string|max:255',
                'title' => 'required|string|max:255', 
                'description' => 'required|string|max:500',
                'keywords' => 'required|string|max:255',
                'content' => 'required|string',
                'author' => 'required|string|max:255',
                'status' => 'required|in:published,draft',
                'featured' => 'required|in:yes,no',
                'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', 
            ]);
 
            DB::beginTransaction();
 
            $post = DB::table('blogs')->where('id', $request->id)->first();
            
            if (!$post) {
                return response()->json([
                    'success' => false,
                    'message' => 'Post not found'
                ], 404);
            }

            $thumbnailPath = $post->thumbnail;
             
            if ($request->hasFile('thumbnail')) { 
                if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
                    Storage::disk('public')->delete($post->thumbnail);
                }
                 
                $thumbnailFile = $request->file('thumbnail');
                $thumbnailFilename = 'thumb_' . time() . '_' . uniqid() . '.' . $thumbnailFile->getClientOriginalExtension();
                $thumbnailPath = $thumbnailFile->storeAs('blog_thumbnails', $thumbnailFilename, 'public');
            }
 
            $slug = $post->slug;
            if ($validated['title'] !== $post->title) {
                $baseSlug = Str::slug($validated['title']);
                $newSlug = $baseSlug;
                $counter = 1;
                
                while (DB::table('blogs')->where('slug', $newSlug)->where('id', '!=', $request->id)->exists()) {
                    $newSlug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                
                $slug = $newSlug;
            }

           
            $updateData = [
                'tag' => $validated['tag'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'keywords' => $validated['keywords'],
                'content' => $validated['content'],
                'author' => $validated['author'],
                'thumbnail' => $thumbnailPath,
                'slug' => $slug,
                'status' => $validated['status'],
                'featured' => $validated['featured']
            ];

            $updated = DB::table('blogs')
                ->where('id', $request->id)
                ->update($updateData);

            if (!$updated) {
                throw new \Exception('Failed to update post in database');
            }

            DB::commit();

            return response()->json([
                'success' => true, 
                'message' => 'Post updated successfully!'
            ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->validator->errors()
            ], 422);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($thumbnailPath) && $thumbnailPath !== $post->thumbnail && Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update post. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An unexpected error occurred'
            ], 500);
        }
    }

    
    

     
    public function deleteBlog($id)
    {
        try {
            DB::beginTransaction();

            $post = DB::table('blogs')->where('id', $id)->first();
            
            if (!$post) {
                return response()->json([
                    'success' => false,
                    'message' => 'Post not found'
                ], 404);
            }
             
            if ($post->thumbnail && Storage::disk('public')->exists($post->thumbnail)) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            
            $deleted = DB::table('blogs')->where('id', $id)->delete();
            
            if (!$deleted) {
                throw new \Exception('Failed to delete post from database');
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Blog post deleted successfully!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Post deletion failed: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'post_id' => $id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting blog post: ' . $e->getMessage()
            ], 500);
        }
    }



    

}
