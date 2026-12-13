<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\SellerResource;
use App\Models\Seller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function login(LoginRequest $request): JsonResponse
    {
        $seller = Seller::where('email', $request->validated('email'))->first();

        if (! $seller || ! Hash::check($request->validated('password'), $seller->password)) {
            return response()->json(['message' => 'Invalid credentials.', 'code' => 'invalid_credentials'], 401);
        }

        if (! $seller->is_active) {
            return response()->json(['message' => 'Seller is inactive.', 'code' => 'seller_inactive'], 403);
        }

        return response()->json([
            'token' => $seller->createToken('api')->plainTextToken,
            'seller' => SellerResource::make($seller)->resolve(),
        ]);
    }

    public function logout(Request $request): Response
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }
}
