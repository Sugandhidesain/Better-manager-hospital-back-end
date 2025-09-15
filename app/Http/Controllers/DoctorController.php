<?php
namespace App\Http\Controllers;

use App\Http\Resources\DoctorResource;
use App\Services\DoctorService;
use App\Http\Requests\DoctorRequest;
use App\Http\Requests\SpecialistHospitalRequest;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    private $doctorService;

    public function __construct(DoctorService $doctorService)
    {
        $this->doctorService = $doctorService;
    }

    public function index()
    {
        $fields  = ['id', 'name', 'photo', 'gender', 'yoe', 'specialists_id', 'hospitals_id'];
        $doctors = $this->doctorService->getAll($fields);
        return response()->json(DoctorResource::collection($doctors));
    }

    public function show($id)
    {
        try {
            $fields = ['*'];
            $doctor = $this->doctorService->getById($id, $fields);
            return response()->json(new DoctorResource($doctor));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Doctor not found'
            ], 404);
        }
    }

    public function store(DoctorRequest $request)
    {
        $doctor = $this->doctorService->create($request->validated());
        return response()->json(new DoctorResource($doctor), 201);
    }

    public function update(DoctorRequest $request, int $id)
    {
        try {
            $doctor = $this->doctorService->update($id, $request->validated());
            return response()->json(new DoctorResource($doctor));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Doctor not found'
            ], 404);
        }
    }


    public function destroy(int $id)
    {
        try {
            $this->doctorService->delete($id);
            return response()->json([
                'message' => 'Doctor deleted successfully'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Doctor not found'
            ], 404);
        }
    }

    public function filterBySpecialistAndHospital(SpecialistHospitalRequest $request)
    {
        $validated = $request->validated();

        $doctors = $this->doctorService->filterBySpecialistAndHospital(
            $validated['specialist_id'],
            $validated['hospital_id']
        );
        return DoctorResource::collection($doctors);
    }


    public function availableSlots(int $doctorId)
    {
        try {
            $availablility = $this->doctorService->getAvailableSlots($doctorId);
            return response()->json(['data' => $availablility]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Doctor not found'
            ], 404);
        }
    }
}
