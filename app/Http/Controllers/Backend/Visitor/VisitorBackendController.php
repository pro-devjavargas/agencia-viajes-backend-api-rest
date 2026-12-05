<?php

namespace App\Http\Controllers\Backend\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Visitor\Visitor;
use Illuminate\Http\Request;
use App\Http\Resources\Backend\Visitor\VisitorResource;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VisitorBackendController extends Controller
{
    public $authUser;

    public function __construct()
    {
        $this->authUser = auth('api')->user();
    }

    public function index()
    {
        $visitantes = Visitor::select([
            'id',
            'phone_number_operator_id',
            'agent_id',
            'name',
            'phone_number',
            'email',
            'agent_name',
            'assist_confirmation',
            'created_at',
        ])
        ->with(['ship_values'])
        ->orderby('id', 'desc')
        ->get();

        return response()->json([
            'visitantes' => VisitorResource::collection($visitantes),
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
