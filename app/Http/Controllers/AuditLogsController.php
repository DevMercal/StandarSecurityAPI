<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\AuditLogs;
use Illuminate\Http\Request;
use App\Trait\AuthorizesApiRequest;
use App\Http\Resources\AuditLogsResource;

class AuditLogsController extends Controller
{

    use AuthorizesApiRequest;
    public function index(Request $request)
    {
        if ($authError = $this->authorizeApiUser('view_logs_system')) {
            return $authError;
        }
        try {
            $logs = AuditLogs::with('user')
                ->when($request->entity, function($query) use ($request){
                    return $query->where('entity', 'LIKE', '%' . $request->entity . '%');
                })
                ->latest()
                ->paginate(30);

            return AuditLogsResource::collection($logs);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Errors Server',
                'errors' => $e->getMessage()
            ], 500);
        }
    }
    public function show($id)
    {
        if ($authError = $this->authorizeApiUser('show_logs_system')) {
            return $authError;
        }
        try {
            $log = AuditLogs::findOrFail($id);
            return new AuditLogsResource($log);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Errors Server',
                'errors' => $e->getMessage()
            ]);
        }
    }
}
