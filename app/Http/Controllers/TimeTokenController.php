<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\TimeToken;
use Illuminate\Support\Facades\DB;
use App\Trait\AuthorizesApiRequest;
use App\Http\Requests\StoreTimeTokenRequest;
use App\Http\Requests\UpdateTimeTokenRequest;

class TimeTokenController extends Controller
{
    use AuthorizesApiRequest;

    public function index()
    {
        if ($authError = $this->authorizeApiUser('view_time_token')) {
            return $authError;
        }
        try {
            $timeToken = TimeToken::all();
            if ($timeToken->isEmpty()) {
                return response()->json([
                    'message' => 'No se encontraron registros.'
                ], 200);
            }else {
                return response()->json([
                    'timeToken' => $timeToken
                ], 200);
            }        
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Errors Server',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreTimeTokenRequest $request)
    {
        if ($authError = $this->authorizeApiUser('create_time_token')) {
            return $authError;
        }
        $validatedData = $request->validated();
        DB::beginTransaction();
        try {
            $timeToken = TimeToken::create([
                'time_token' => $validatedData['timeToken'],
                'description' => $validatedData['description'],
                'is_active' => 1
            ]);
            DB::commit();
            return response()->json([
                'message' => 'Registro de tiempo de token correcto.',
                'timeToken' => $timeToken
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Errors Server',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateTimeTokenRequest $request, TimeToken $timeToken)
    {
        //
    }

    public function destroy(TimeToken $timeToken)
    {
        //
    }
}
