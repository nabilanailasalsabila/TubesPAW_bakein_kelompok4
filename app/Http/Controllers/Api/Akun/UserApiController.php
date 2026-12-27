<?php
namespace App\Http\Controllers\Api\Akun;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
/**
* REST API Pengguna (GET). Pemilik: Abiyyu Wahyu Adji
*/
class UserApiController extends Controller
{
/** GET /api/v1/users */
public function index(Request $request): AnonymousResourceCollection
{
$users = User::withCount('orders')->when($request->filled('role'), fn ($q) => $q->where('role', $request->input('role')))->orderBy('name')->paginate(20);
return UserResource::collection($users);
}
/** GET /api/v1/users/{id} */
public function show(User $user): UserResource
{
return new UserResource($user->loadCount('orders'));
}
}