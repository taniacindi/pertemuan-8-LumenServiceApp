<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostsController extends Controller
{
    public function index(Request $request)
    {
        if (Gate::forUser(Auth::user())->denies('read-post')) {
            return response()->json([
                "success" => false,
                "status" => 403,
                "message" => "You are unauthorized"
            ], 403);
        }

        if (Auth::user()->role == 'admin') {
            $posts = Post::orderBy("id", "DESC")->paginate(2)->toArray();
        } else {
            $posts = Post::where('user_id', Auth::user()->id)
                ->orderBy("id", "DESC")
                ->paginate(2)
                ->toArray();
        }

        $response = [
            "total_count" => $posts["total"],
            "limit" => $posts["per_page"],
            "pagination" => [
                "next_page" => $posts["next_page_url"],
                "current_page" => $posts["current_page"]
            ],
            "data" => $posts["data"],
        ];

        return response()->json($response, 200);
    }

    public function store(Request $request)
    {
        if (Gate::forUser(Auth::user())->denies('create-post')) {
            return response()->json([
                'success' => false,
                'status' => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        $input = $request->except('image');

        $validationRules = [
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'status' => 'required|in:draft,published',
            'user_id' => 'required|exists:users,id'
        ];

        $validator = \Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post = Post::create($input);

        if ($request->hasFile('image')) {
            $extension = $request->file('image')->getClientOriginalExtension();

            $imageName = $post->id . '.' . $extension;

            $uploadPath = storage_path('uploads/image_post');

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $request->file('image')->move($uploadPath, $imageName);

            $post->image = $imageName;
            $post->save();
        }

        return response()->json($post, 200);
    }


    public function show(Request $request, $id)
    {
        $acceptHeader = $request->header('Accept');

        if ($acceptHeader !== 'application/json' && $acceptHeader !== 'application/xml') {
            return response('Not Acceptable!', 406);
        }

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        if (Gate::forUser(Auth::user())->denies('read-detail-post', $post)) {
            return response()->json([
                'success' => false,
                'status' => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        if ($acceptHeader === 'application/json') {
            return response()->json($post, 200);
        } else {
            $xml = new \SimpleXMLElement('<post/>');

            foreach ($post->getAttributes() as $key => $value) {
                $xml->addChild(
                    $key,
                    htmlspecialchars((string) $value, ENT_XML1, 'UTF-8')
                );
            }

            return response($xml->asXML(), 200)
                ->header('Content-Type', 'application/xml');
        }
    }

    public function update(Request $request, $id)
    {
        $input = $request->all();

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }

        // authorization
        if (Gate::denies('update-post', $post)) {
            return response()->json([
                'success' => false,
                'status' => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        $validationRules = [
            'title' => 'required|min:5',
            'content' => 'required|min:10',
            'status' => 'required|in:draft,published',
        ];

        $validator = \Validator::make($input, $validationRules);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $post->fill($input);
        $post->save();

        return response()->json($post, 200);
    }

    public function destroy(Request $request, $id)
    {
        $acceptHeader = $request->header('Accept');

        if ($acceptHeader !== 'application/json' && $acceptHeader !== 'application/xml') {
            return response('Not Acceptable!', 406);
        }

        $post = Post::find($id);

        if (!$post) {
            abort(404);
        }
        if (Gate::forUser(Auth::user())->denies('delete-post', $post)) {
            return response()->json([
                'success' => false,
                'status' => 403,
                'message' => 'You are unauthorized'
            ], 403);
        }

        $post->delete();

        $message = [
            'message' => 'deleted successfully',
            'post_id' => $id
        ];

        if ($acceptHeader === 'application/json') {
            return response()->json($message, 200);
        } else {
            $xml = new \SimpleXMLElement('<response/>');

            foreach ($message as $key => $value) {
                $xml->addChild(
                    $key,
                    htmlspecialchars((string) $value, ENT_XML1, 'UTF-8')
                );
            }

            return response($xml->asXML(), 200)
                ->header('Content-Type', 'application/xml');
        }
    }

    public function image(Request $request)
    {
        $imageName = basename($request->query('imageName'));

        $imagePath = storage_path('uploads/image_post') . '/' . $imageName;

        if (file_exists($imagePath)) {
            return response(file_get_contents($imagePath), 200)
                ->header('Content-Type', 'image/jpeg');
        }

        return response()->json([
            'message' => 'Image not found'
        ], 404);
    }

}
