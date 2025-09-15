<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('doctors');
        return [
            'name' => 'required|string|unique:doctors,name'. $id,
            'photo' => $this->isMethod('post') ? 'required|image|max:2048' : 'sometimes|image|max:2048',
            'about' => 'required|string',
            'yoe' => 'required|numeric|min:0',
            'gender' => 'required|string|in:male,female',
            'specialists_id' => 'required|exists:specialists,id',
            'hospitals_id' => 'required|exists:hospitals,id',
        ];
    }


     public function messages(): array
    {
        return [
            'specialists_id.required' => 'Please select a specialist',
            'hospitals_id.required' => 'Please select a hospital',
            'specialists_id.exists' => 'Selected specialist does not exist',
            'hospitals_id.exists' => 'Selected hospital does not exist'
        ];
    }
}
