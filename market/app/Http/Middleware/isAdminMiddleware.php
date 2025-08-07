<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //проверяет, является ли текущий пользователь администратором, основываясь на значении поля is_admin в таблице users, можно делать через if(auth()->user()->hasRole('admin'))
        if(auth()->user()->is_admin){

            return $next($request);
        }

        return response([
            'message' => 'forbidden'
        ], \Illuminate\Http\Response::HTTP_FORBIDDEN); 
    }
}
