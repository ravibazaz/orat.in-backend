<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Blog;
use Auth;
use Validator;
use Config;
use Mail;
use File;
use DB;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function blogList()
    {
        $data['title']='Blog list';
        $data['blog'] = Blog::orderBy('id', 'desc')->get();
        return view('admin.pages.blog.blog_list',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add_blog_form_html()
    {
        $data['title'] = 'Blog Add';
        return view('admin.pages.blog.blog_form_html', $data);
    }

     public function add_blog(Request $request)
        {
    
            if ($request->edit_id != '') {
    
                $blog = Blog::findOrFail($request->edit_id);
                $blog->blog_title = $request->blog_title;
                $str = strtolower($request->blog_title); 
    
                // Replace the spaces with hyphens 
                $slug = str_replace(' ', '-', $str); 

                $blog->blog_slug = $slug;
                
                
                if (isset($request->blog_thumb_img) && !empty($request->blog_thumb_img)) {
                    if ($request->hasFile('blog_thumb_img')) {
                        if ($blog->blog_thumb_img != null) {
                            $filePath=public_path('upload/blog/'.$blog->blog_thumb_img);
                            if (File::exists($filePath)) {
                                File::delete($filePath);
                            }
                        }
                        $c_image=$request->file('blog_thumb_img');
                        $milisecond=round(microtime(true)*1000);
                        $name=$c_image->getClientOriginalName();
                        $actual_name=str_replace(" ","_",$name);
                        $uploadName=$milisecond."_".$actual_name;
                        $c_image->move(public_path().'/upload/blog/',$uploadName);
                        $url = media_url('upload/blog/'.$uploadName);
                        $c_image = $uploadName;
                       // $blog->blog_thumb_img = $url;
                        $blog->blog_thumb_img = $uploadName;
                    }
                }
                if (isset($request->blog_img) && !empty($request->blog_img)) {
                    if ($request->hasFile('blog_img')) {
                        if ($blog->blog_img != null) {
                            $filePath=public_path('upload/blog/'.$blog->blog_img);
                            if (File::exists($filePath)) {
                                File::delete($filePath);
                            }
                        }
                        $c_image=$request->file('blog_img');
                        $milisecond=round(microtime(true)*1000);
                        $name=$c_image->getClientOriginalName();
                        $actual_name=str_replace(" ","_",$name);
                        $uploadName=$milisecond."_".$actual_name;
                        $c_image->move(public_path().'/upload/blog/',$uploadName);
                        $url = media_url('upload/blog/'.$uploadName);
                        $c_image = $uploadName;
                        //$blog->blog_img = $url;
                        $blog->blog_img = $uploadName;
                    }
                }
                $blog->blog_short_desc = $request->blog_short_desc;
                $blog->blog_long_desc = $request->blog_long_desc;
                $blog->status = $request->status;
                $blog->save();
            } else {
                $url = '';
                
                $blog = new blog();
                $blog->blog_title = $request->blog_title;

                $str = strtolower($request->blog_title); 
    
                // Replace the spaces with hyphens 
                $slug = str_replace(' ', '-', $str); 

                $blog->blog_slug = $slug;
                
                
                if (isset($request->blog_thumb_img) && !empty($request->blog_thumb_img)) {
                    if ($request->hasFile('blog_thumb_img')) {
                        $c_image=$request->file('blog_thumb_img');
                        $milisecond=round(microtime(true)*1000);
                        $name=$c_image->getClientOriginalName();
                        $actual_name=str_replace(" ","_",$name);
                        $uploadName=$milisecond."_".$actual_name;
                        $c_image->move(public_path().'/upload/blog/',$uploadName);
                        $url = media_url('upload/blog/'.$uploadName);
                        $c_image = $uploadName;
                        //$blog->blog_thumb_img = $url;
                        $blog->blog_thumb_img = $uploadName;
                    }
                }
                if (isset($request->blog_img) && !empty($request->blog_img)) {
                    if ($request->hasFile('blog_img')) {
                        $c_image=$request->file('blog_img');
                        $milisecond=round(microtime(true)*1000);
                        $name=$c_image->getClientOriginalName();
                        $actual_name=str_replace(" ","_",$name);
                        $uploadName=$milisecond."_".$actual_name;
                        $c_image->move(public_path().'/upload/blog/',$uploadName);
                        $url = media_url('upload/blog/'.$uploadName);
                        $c_image = $uploadName;
                       // $blog->blog_img = $url;
                        $blog->blog_img = $uploadName;
                    }
                }
                $blog->blog_short_desc = $request->blog_short_desc;
                $blog->blog_long_desc = $request->blog_long_desc;
                $blog->status = $request->status;
                $blog->save();
            }
    
            if ($blog) {
                if ($request->edit_id != ''){
                return redirect('admin/blog/list')->with('success', 'Blog Updated Successfully');
                }else{
                return redirect('admin/blog/list')->with('success', 'Blog Added Successfully');  
                }
            } else {
                 return redirect('admin/blog/list')->with('success', 'Blog is not added'); 
            }
        }
    
        public function edit_blog(Request $request)
        {
    
            $data['form_id'] = $form_id = $request->form_id;    
            $data['editData'] = Blog::where('id', $form_id)->first();
            return view('admin.pages.blog.blog_form_html', $data);
        }
    
        public function delete_blog($id)
        {
    
            $data['blog'] = Blog::where('id', $id)->forceDelete();
            return redirect()->back();
        }
}
