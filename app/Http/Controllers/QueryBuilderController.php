<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Constraint\Count;

use function Symfony\Component\Clock\now;

class QueryBuilderController extends Controller
{
    // List Users
    public function list(Request $request)
    {
        $users = User::all();

        return response()->json($users);
    }
}
