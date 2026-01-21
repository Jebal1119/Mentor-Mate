<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
class CertificateEditRequest extends FormRequest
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
            
				"course_completed" => "nullable|string",
				"course_name" => "nullable|string",
				"project" => "nullable|string",
				"project_completed" => "nullable|string",
				"about_project" => "nullable",
				"conference_paper" => "nullable|string",
				"journal_publishes" => "nullable|string",
				"patent_applied" => "nullable|string",
				"workshops_seminars" => "nullable|string",
				"competitions_attended" => "nullable",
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
