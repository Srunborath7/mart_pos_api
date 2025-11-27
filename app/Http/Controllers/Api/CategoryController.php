<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
class CategoryController extends Controller
{
    public function search(Request $req){
        $query = $req->query('q');
        $categories = Category::where('name','like',"%" . $query . "%")->get();
        return response()->json([
            'Query' => $query,
            'data' => $categories->load("user"),
            'message' => "Get category successfully!"
        ]);
    }
    public function index()
    {
        $categories = Category::with('user')->get();
        return response()->json(['data' => $categories], 200);
    }

    public function show($id)
    {
        $category = Category::with('user')->find($id);
        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json($category, 200);
    }

    public function store(CreateCategoryRequest $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validated();

        $category = Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'create_by' => $user->id, 
        ]);

        return response()->json([
            'message' => 'Category created successfully!',
            'category' => $category,
        ], 201);
    }
    public function bulkStore(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $categories = $request->input('categories', []);

        $inserted = [];
        foreach ($categories as $cat) {
            $category = Category::create([
                'name' => $cat['name'] ?? 'No Name',
                'description' => $cat['description'] ?? null,
                'create_by' => $user->id,
            ]);
            $inserted[] = $category;
        }

        return response()->json([
            'message' => 'Categories imported successfully!',
            'categories' => $inserted,
        ], 201);
    }
    public function update(CreateCategoryRequest $req ,$id){
        $user = $req->user();
        if (!$user){
            return response()->json([
                "message"=>"Unauthorized!"
            ],401);
        };
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                "message" => "Category not found."
            ], 404);
        }
        $category->update([
            'name' => $req->name,
            'description' => $req->description ?? $category->description,
        ]);

        return response()->json([
            "message" => "Category updated successfully.",
            "data" => $category
        ]);
    }
    public function destroy(Request $req, $id)
    {
        $user = $req->user();
        if (!$user) {
            return response()->json([
                "message" => "Unauthorized!"
            ], 401);
        }
        $category = Category::find($id);
        if (!$category) {
            return response()->json([
                "message" => "Category not found."
            ], 404);
        }
        $category->delete();

        return response()->json([
            "message" => "Category deleted successfully."
        ]);
    }

}
