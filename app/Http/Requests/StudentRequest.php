<?php
// app/Http/Requests/StudentRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;

        return [
            'registration_no' => [
                'required', 'string', 'max:50',
                Rule::unique('students')->ignore($studentId),
            ],
            'name'           => 'required|string|max:255',
            'cnic'           => [
                'required', 'string', 'max:15',
                Rule::unique('students')->ignore($studentId),
            ],
            'gender'         => 'required|in:male,female,other',
            'phone'          => 'required|string|max:15',
            'email'          => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($studentId),
            ],
            'address'        => 'required|string',
            'department'     => 'required|string|max:100',
            'admission_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'registration_no.unique' => 'This registration number is already in use.',
            'cnic.unique'            => 'This CNIC is already registered.',
            'email.unique'           => 'This email is already registered.',
        ];
    }
}