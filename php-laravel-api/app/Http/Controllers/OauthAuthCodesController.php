<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\OauthAuthCodesAddRequest;
use App\Http\Requests\OauthAuthCodesEditRequest;
use App\Models\OauthAuthCodes;
use Illuminate\Http\Request;
use Exception;
class OauthAuthCodesController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = OauthAuthCodes::query();
		if($request->search){
			$search = trim($request->search);
			OauthAuthCodes::search($query, $search);
		}
		$orderby = $request->orderby ?? "oauth_auth_codes.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, OauthAuthCodes::listFields());
		return $this->respond($records);
	}
}
