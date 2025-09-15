<?php

namespace App\Repositories;

use App\Models\Doctor;


class DoctorRepository
{

    public function getAll(array $fields)
    {
        return Doctor::select($fields)->with(['specialist', 'hospital'])->latest()->paginate(10);
    }

    public function getById(int $id, array $fields)
    {
        return Doctor::select($fields)->with(['specialist', 'hospital', 'bookingTransactions.user'])->findorfail($id);
    }

    public function create(array $data)
    {
        return Doctor::create($data);
    }


    public function update(int $id, array $data)
    {
        $doctor = Doctor::findorfail($id);
        $doctor->update($data);
        return $doctor;
    }


    public function delete(int $id)
    {
        $doctor = Doctor::findorfail($id);
        $doctor->delete();
    }

    public function filterBySpecialistAndHospital(int $specialistId, int $hospitalId)
    {
        return Doctor::with(['specialist', 'hospital'])
        ->where('specialists_id', $specialistId)
        ->where('hospitals_id', $hospitalId)
        ->get();
    }
}
