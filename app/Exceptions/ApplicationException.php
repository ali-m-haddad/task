<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class ApplicationException extends Exception
{
    public function render(Request $request)
    {
        return response()->json([
            "ok" => false,
            'message' => $this->message
        ], $this->getCode() != 0 ? $this->getCode() : 500);
    }
}
