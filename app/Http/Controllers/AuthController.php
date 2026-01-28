<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required'
        ]);

        $login = $data['login'];
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$field => $login, 'password' => $data['password']];

        $token = auth('api')->attempt($credentials);

        if (! $token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $ttl = auth('api')->factory()->getTTL();

        $cookie = cookie(
            'token',
            $token,
            $ttl,
            '/',
            null,
            false,  
            true,  
            false,  
            'lax'  
        );

        return response()->json([
            'user' => auth('api')->user()
        ])->cookie($cookie);  
    }

    public function me()
    {
        try {
            $user = auth('api')->user();

            if (!$user) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            return response()->json($user);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json(['message' => 'Token expired'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json(['message' => 'Token invalid'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json(['message' => 'Token error: ' . $e->getMessage()], 401);
        } catch (\Exception $e) {
            \Log::error('Me endpoint error: ' . $e->getMessage());
            return response()->json(['message' => 'Server error'], 500);
        }
    }

    public function logout()
    {
        auth('api')->logout();

        $cookie = cookie(
            'token',
            null,           
            -1,            
            '/',            
            null,           
            false,          
            true,          
            false,         
            'lax'          
        );

        return response()->json(['message' => 'Logged out'])
            ->cookie($cookie);
    }

    public function refresh()
    {
        $token = auth('api')->refresh();
        $ttl = auth('api')->factory()->getTTL();

        $cookie = cookie('token', $token, $ttl, '/', null, false, true, false, 'none');

        return response()->json(['message' => 'Token refreshed'])
            ->cookie($cookie);
    }
}
