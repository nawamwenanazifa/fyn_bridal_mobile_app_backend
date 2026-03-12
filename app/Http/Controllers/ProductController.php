<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Get all products with optional filtering
    public function index(Request $request)
    {
        try {
            $query = Product::with('category');

            // Filter by category
            if ($request->has('category_id') && $request->category_id) {
                $query->where('category_id', $request->category_id);
            }

            // Filter by featured
            if ($request->has('featured') && $request->featured) {
                $query->where('is_featured', true);
            }

            // Filter by in stock
            if ($request->has('in_stock') && $request->in_stock) {
                $query->where('in_stock', true);
            }

            // Search by name
            if ($request->has('search') && $request->search) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            // Sort products
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            if ($request->has('per_page')) {
                $products = $query->paginate($request->per_page);
            } else {
                $products = $query->get();
            }

            return response()->json([
                'success' => true,
                'products' => $products,
                'message' => 'Products retrieved successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get single product
    public function show($id)
    {
        try {
            $product = Product::with('category')->find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'product' => $product,
                'message' => 'Product retrieved successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get products by category ID
    public function byCategory($categoryId)
    {
        try {
            // Validate category exists
            $category = \App\Models\Category::find($categoryId);
            
            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found'
                ], 404);
            }

            $products = Product::where('category_id', $categoryId)
                ->with('category')
                ->where('in_stock', true)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'category' => [
                    'id' => $category->id,
                    'name' => $category->name
                ],
                'products' => $products,
                'message' => 'Products retrieved successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get featured products
    public function featured()
    {
        try {
            $products = Product::with('category')
                ->where('is_featured', true)
                ->where('in_stock', true)
                ->limit(8)
                ->get();

            return response()->json([
                'success' => true,
                'products' => $products,
                'message' => 'Featured products retrieved successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve featured products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Get new products
    public function new()
    {
        try {
            $products = Product::with('category')
                ->where('in_stock', true)
                ->orderBy('created_at', 'desc')
                ->limit(8)
                ->get();

            return response()->json([
                'success' => true,
                'products' => $products,
                'message' => 'New products retrieved successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve new products',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Create new product
    public function store(Request $request)
    {
        try {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'description' => 'nullable|string',
                'color' => 'nullable|string',
                'image' => 'nullable|string|url',
                'rating' => 'nullable|numeric|min:0|max:5',
                'in_stock' => 'sometimes|boolean',
                'is_featured' => 'sometimes|boolean',
            ]);

            $product = Product::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'price' => $request->price,
                'description' => $request->description,
                'color' => $request->color,
                'image' => $request->image,
                'rating' => $request->rating ?? 0,
                'in_stock' => $request->in_stock ?? true,
                'is_featured' => $request->is_featured ?? false,
            ]);

            // Load the category relationship
            $product->load('category');

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'product' => $product,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update product
    public function update(Request $request, $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $request->validate([
                'category_id' => 'sometimes|exists:categories,id',
                'name' => 'sometimes|required|string|max:255',
                'price' => 'sometimes|required|numeric|min:0',
                'description' => 'nullable|string',
                'color' => 'nullable|string',
                'image' => 'nullable|string|url',
                'rating' => 'nullable|numeric|min:0|max:5',
                'in_stock' => 'sometimes|boolean',
                'is_featured' => 'sometimes|boolean',
            ]);

            $product->update($request->all());
            $product->load('category');

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'product' => $product,
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Delete product
    public function destroy($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Update product stock
    public function updateStock(Request $request, $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $request->validate([
                'in_stock' => 'required|boolean',
            ]);

            $product->update([
                'in_stock' => $request->in_stock
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Product stock updated successfully',
                'product' => $product,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product stock',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}