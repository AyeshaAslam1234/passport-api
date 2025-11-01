<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\validator;
use App\Models\Post;

class PostController extends Controller
{
     public function index(Request $request){
        $post = Post::paginate(5);

        return response()->json([
            'status' => 1,
            'message' => 'post fetched',
            'data' => $post
        ]);
    }   
    public function store(Request $request){
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'body' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'validation error',
                'data' => $validator->errors()->all(),
            ], 401);
        }

        $post = Post::create([
            'title'=> $request->title,
            'body' => $request->body
        ]);

        return response()->json([
            "status" => true,
            "message" => "post created successfully",
        ]);
    }

    public function show(Request $request, $id){
        $post = Post::find($id);

         return response()->json([
            "status" => true,
            "message" => "all post return",
            'data' => $post
        ]);
    }
    public function update(Request $request, $id){
         $validator = Validator::make($request->all(), [
            'title' => 'required',
            'body' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'validation error',
                'data' => $validator->errors()->all(),
            ], 401);
        }
        $post =Post::find($id);
        $post->title = $request->title;
        $post ->body = $request->body;
        $post->save();

          return response()->json([
            "status" => true,
            "message" => "Post updated",
            'data' => $post
        ]);
    }
    public function destroy(Request $request, $id){
        $post = Post::find($id);
        $post->delete();

        return response()->json([
            "status" => true,
            "message" => "Post deleted successfully",
            'data' => null
        ]);
    }

    
}
