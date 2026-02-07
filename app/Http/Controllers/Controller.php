<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function respone_paginate($page, $msg='', $data){
        return response()->json([
            'result' => true,
            'message' => $msg,
            'data' => $data,
            'pagination' => [
                'total' => $page->total(),
                'total_page' => $page->lastPage(),
                'current_page' => $page->currentPage(),
                'has_morePage' => $page->hasMorePages(),
            ]
        ]);
    }
}
