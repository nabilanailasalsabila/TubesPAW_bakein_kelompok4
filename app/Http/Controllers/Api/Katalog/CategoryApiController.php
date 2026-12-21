<?php

namespace App\Http\Controllers\Api\Katalog;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * REST API Kategori (GET). Pemilik: Galih Irgy Fachridza
 */
class CategoryApiController extends Controller
{
    /** GET /api/v1/categories */
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(
            Category::withCount('products')->orderBy('name')->get()
        );
    }

    /** GET /api/v1/categories/{id} */
    public function show(Category $category): CategoryResource
    {
        return new CategoryResource(
            $category->load(['products' => fn ($q) => $q->active()])->loadCount('products')
        );
    }
}