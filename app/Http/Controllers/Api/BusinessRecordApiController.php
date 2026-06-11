<?php

namespace App\Http\Controllers\Api;

use App\Enums\RecordStatus;
use App\Http\Controllers\Controller;
use App\Models\BusinessRecord;
use App\Repositories\Contracts\BusinessRecordRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessRecordApiController extends Controller
{
    public function __construct(private BusinessRecordRepositoryInterface $records) {}

    public function index(Request $request)
    {
        $records = $this->records->paginateForCompany(
            $request->user()->company_id,
            $request->only(['status', 'type', 'search'])
        );

        return response()->json($records);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['required', 'string', 'max:100'],
        ]);

        $record = $this->records->create([
            'company_id' => $request->user()->company_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'reference_number' => 'BR-'.strtoupper(Str::random(8)),
            'status' => RecordStatus::Pending,
            'created_by' => $request->user()->id,
        ]);

        return response()->json($record->load('creator'), 201);
    }

    public function show(BusinessRecord $record)
    {
        $this->authorizeRecord($record);

        return response()->json($this->records->find($record->id));
    }

    public function update(Request $request, BusinessRecord $record)
    {
        $this->authorizeRecord($record);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'type' => ['sometimes', 'string', 'max:100'],
        ]);

        return response()->json($this->records->update($record, $data));
    }

    public function destroy(BusinessRecord $record)
    {
        $this->authorizeRecord($record);
        $this->records->delete($record);

        return response()->json(null, 204);
    }

    private function authorizeRecord(BusinessRecord $record): void
    {
        if ($record->company_id !== auth()->user()->company_id) {
            abort(403);
        }
    }
}
