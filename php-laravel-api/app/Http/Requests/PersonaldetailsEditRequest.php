<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
class PersonaldetailsEditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
		
        return [
            
				"name" => "nullable|string",
				"age" => "nullable|numeric",
				"date_of_birth" => "nullable|date",
				"school_name" => "nullable|string",
				"fathers_name" => "nullable|string",
				"fathers_occuption" => "nullable|string",
				"mothers_name" => "nullable|string",
				"mothers_occupation" => "nullable|string",
				"address" => "nullable",
				"city" => "nullable|string",
				"state" => "nullable|string",
				"country" => "nullable|string",
				"pincode" => "nullable|string",
				"blood_group" => "nullable|string",
				"disability" => "nullable|string",
				"nationality" => "nullable|string",
        ];
    }

	public function messages()
    {
        return [
            //using laravel default validation messages
        ];
    }

	/**
     * If validator fails return the exception in json form
     * @param Validator $validator
     * @return array
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json($validator->errors(), 422));
    }
}
