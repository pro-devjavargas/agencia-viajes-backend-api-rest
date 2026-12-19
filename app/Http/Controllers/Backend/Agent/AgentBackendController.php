<?php

namespace App\Http\Controllers\Backend\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agent\Agent;
use App\Http\Resources\Backend\Agent\AgentResource;

class AgentBackendController extends Controller
{
    public $authUser;

    public function __construct()
    {
        $this->authUser = auth('api')->user();
    }

    public function index()
    {
        $agentes = Agent::orderBy('id')->get();

        return response()->json([
            'agentes' => AgentResource::collection($agentes),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
