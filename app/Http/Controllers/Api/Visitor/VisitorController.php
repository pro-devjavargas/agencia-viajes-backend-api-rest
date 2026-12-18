<?php

namespace App\Http\Controllers\Api\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CurrentEvent\CurrentEvent;
use App\Http\Requests\Api\Visitor\VisitorFormRequest;
use App\Models\PhoneNumberOperator\PhoneNumberOperator;
use App\Models\Visitor\Visitor;
use App\Models\Agent\Agent;
use App\Models\ShipValue\ShipValue;
use App\Models\DniType\DniType;
use App\Events\Api\Visitor\VisitorCreateEvent;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class VisitorController extends Controller
{
    public function index()
    {
        $current_event = CurrentEvent::orderBy('id')->first();
        $operators     = PhoneNumberOperator::orderBy('id')->select('id', 'code as name')->get();
        $agents        = Agent::orderBy('id')->select('id', 'name', 'key')->get();
        $shipValues    = ShipValue::orderBy('order')->select('id', 'title as name')->get();
        // $dniTypes      = DniType::orderBy('id')->select('id', 'iso as name')->get();

        $shipValues = array_map(function ($shipValue) {
            return [
                'id'    => $shipValue['id'],
                'name'  => $shipValue['name'],
                'check' => false,
            ];
        }, $shipValues->toArray());

        return response()->json([
            'evento'       => $current_event,
            'operadoras'   => $operators,
            'agentes'      => $agents,
            'preferencias' => $shipValues,
            // 'documentacion' => $dniTypes,
        ]);
    }

    public function store(VisitorFormRequest $request)
    {
        try
        {
            // $current_event_id = CurrentEvent::where('open_service', true)->select('id')->first()?->id;
            $newVisitor = new Visitor($request->validated());
            $newVisitor->code = random_code(6);
            $newVisitor->save();
            $newVisitor->ship_values()->sync($request->ship_values_id);

            event(new VisitorCreateEvent($newVisitor));

            return response()->json([
                'done'    => true,
                'visitor' => $newVisitor->name,
            ]);
        }
        catch(ModelNotFoundException $ex)
        {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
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
