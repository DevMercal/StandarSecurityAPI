<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\ExpiryMonth;
use Illuminate\Support\Facades\DB;
use App\Trait\AuthorizesApiRequest;
use App\Http\Requests\StoreExpiryMonthRequest;
use App\Http\Requests\UpdateExpiryMonthRequest;
use App\Http\Resources\ExpiryMonthsResource;

class ExpiryMonthController extends Controller
{
    use AuthorizesApiRequest;
    
    public function index()
    {
        if ($authError = $this->authorizeApiUser('view_expiry_months')) {
            return $authError;
        }
        try {
            $expiryMonth = ExpiryMonth::all();
            if ($expiryMonth->isEmpty()) {
                return response()->json([
                    'message' => 'No se encontraron registros.'
                ], 200);
            }else {
                return response()->json([
                    'expiryMonth' => ExpiryMonthsResource::collection($expiryMonth)
                ], 200);
            }
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Errors Server',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreExpiryMonthRequest $request)
    {
        if ($authError = $this->authorizeApiUser('create_expiry_months')) {
            return $authError;
        }
        $validatedData = $request->validated();
        DB::beginTransaction();
        try {
            $expiryMonth = ExpiryMonth::create([
                'months' => $validatedData['months'],
                'description' => $validatedData['description']
            ]);
            DB::commit();
            return response()->json([
                'message' => 'Tiempo de expiración de clave registrado.',
                'expiryMonths' => new ExpiryMonthsResource($expiryMonth)
            ], 201);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Errors Server',
                'errors' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateExpiryMonthRequest $request, ExpiryMonth $expiryMonth)
    {
        //
    }

    public function destroy(ExpiryMonth $expiryMonth)
    {
        //
    }
}
