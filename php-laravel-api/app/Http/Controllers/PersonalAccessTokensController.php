<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\PersonalAccessTokensAddRequest;
use App\Http\Requests\PersonalAccessTokensEditRequest;
use App\Models\PersonalAccessTokens;
use Illuminate\Http\Request;
use Exception;
class PersonalAccessTokensController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = PersonalAccessTokens::query();
		if($request->search){
			$search = trim($request->search);
			PersonalAccessTokens::search($query, $search);
		}
		$orderby = $request->orderby ?? "personal_access_tokens.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, PersonalAccessTokens::listFields());
		return $this->respond($records);
	}
	

	/**
     * Select table record by ID
	 * @param string $rec_id
     * @return \Illuminate\View\View
     */
	function view($rec_id = null){
		$query = PersonalAccessTokens::query();
		$record = $query->findOrFail($rec_id, PersonalAccessTokens::viewFields());
		return $this->respond($record);
	}
}
