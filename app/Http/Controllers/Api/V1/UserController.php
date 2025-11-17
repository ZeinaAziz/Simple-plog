<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\V1\User;
use Illuminate\Http\Request;
use App\Services\V1\UserService;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\User\UserResource;
use App\Http\Resources\V1\User\UserCollection;



class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Display a listing of the users.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('perPage', 10);
        $users = $this->userService->index($perPage);
        // return $this->successResponse('Users retrieved successfully', $users);
        // return $this->successResponse('Users retrieved successfully',UserResource::collection($users));
        return $this->formatPaginatedData('Users retrieved successfully',new UserCollection($users));
    }
    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $getUser = $this->userService->show($user);
        // if(!$getUser){
        //     throw new ModelNotFoundException('User not found');
        // }
        return $this->successResponse('User retrieved successfully',new UserResource($getUser));
    }
    /**
     * Remove the specified user from storage.
     */
    public function destroy(int $id)
    {
        $this->userService->destroy($id);
        return $this->successResponse('User deleted successfully');
    }
}
