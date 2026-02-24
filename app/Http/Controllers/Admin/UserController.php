<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UserStoreRequest;
use App\Http\Resources\Admin\User\UserDetailsApiResource;
use App\Http\Resources\Admin\User\UsersListApiResource;
use App\Models\User;
use App\RestfulApi\ApiResponse;
use App\RestfulApi\ApiResponseBuilder;
use App\Services\UserService;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use function PHPUnit\Framework\isNull;

class UserController extends Controller
{

    public function __construct(private UserService $userService)
    {

    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $usersQuery = User::query();
        if ($request->has('email')) {
            $usersQuery = $usersQuery->whereEmail($request->email);
        }
        $users = $usersQuery->paginate();

      /*      return response()->json([
                'data' => $users,
            ]);
      */
        return UsersListApiResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {

            $validator = Validator::make($request->all(),
                [
                    'first_name' => ['required', 'string', 'min:1', 'max:255'],
                    'last_name' => ['required', 'string', 'min:1', 'max:255'],
                    'email' => ['required', 'email', 'unique:users,email'],
                    'password' => ['required', 'string', 'min:8', 'max:255'],
                ]
            );
            if ($validator->fails())
                return response()->json([
                    'errors' => $validator->errors()
                ],422);

            $result = $this->userService->registerUser($validator->validated());

            if (!$result->success) {
                return \App\RestfulApi\Facades\ApiResponse::withMessage('Something is wrong. try again later!')->withStatus(500)->build()->response();
            }
            return \App\RestfulApi\Facades\ApiResponse::withMessage('User created successfully.')->withData($result->data)->build()->response();




//            return response()->json([
//                'message' => "something went wrong",
//            ],500);

            //with ApiResponse class
//            return $this->apiResponse(message: 'something is wrong. try again later or try later', status: 500);

            // with builder class
//            return (new ApiResponseBuilder())->withMessage('something is wrong. try again later or try later')->withStatus(500)->build()->response();



//       return response()->json([
//           'message' => 'User created successfully',
//           'data' => $user,
//       ]);

//        return $this->apiResponse(message: 'user created successfully', data: $user); // the way of using private method in this class

        // using ApiResponse class

/*        $resp = new ApiResponse();
        $resp->setMessage('User successfully created');
        $resp->setData($user);
        $resp->setAppends([
            'new' => 'hiiii'
        ]);
        return $resp->response();   */

        // using builder design pattern
//        $response = new ApiResponseBuilder();
//        return $response->withMessage('User successfully created')->withData($user)->build()->response();
        //or return (new ApiResponseBuilder())->withMessage('User successfully created')->withData($user)->build()->response();


        // using facade of ApiResponseBuilder
//        return \App\RestfulApi\Facades\ApiResponse::withMessage('User successfully created')->withData($user)->build()->response();
    }


    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
     /*   return response()->json([
            'data' => $user,
        ]);  */

        return new UserDetailsApiResource($user); // because we have one Object
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        try {
            $validator = Validator::make($request->all(),
                [
                    'first_name' => ['required', 'string', 'min:1', 'max:255'],
                    'last_name' => ['required', 'string', 'min:1', 'max:255'],
                    'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user)],
                    'password' => ['nullable', 'string', 'min:8', 'max:255'],
                ]
            );
            if ($validator->fails())
                return response()->json([
                    'errors' => $validator->errors()
                ],422);


            $inputs = $validator->validated();
            if (isset($inputs['password']))
                $inputs['password'] = Hash::make($inputs['password']);

            $user->update($inputs);
        }catch (\Throwable $tr){
            app()[ExceptionHandler::class]->report($tr);
            return response()->json([
                'message' => "something went wrong",
//                'errors' => $exception->getMessage()
            ],500);
        }

        return response()->json([

            'message' => 'User updated successfully',
            'data' => $user,

        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
           $user->delete($user);
        }catch (\Throwable $tr){
            app()[ExceptionHandler::class]->report($tr);
            return response()->json([
                'message' => "something went wrong",
//                'errors' => $exception->getMessage()
            ],500);
        }

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    private function apiResponse($message = null, $data = null, $status = 200){
        $body = [];
        !isnull($message) && $body['message'] = $message;
        !isnull($data) && $body['data'] = $data;
        return response()->json($body, $status);
    }
}
