<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\OauthAccessTokensAddRequest;
use App\Http\Requests\OauthAccessTokensEditRequest;
use App\Models\OauthAccessTokens;
use Illuminate\Http\Request;
use Exception;
class OauthAccessTokensController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = OauthAccessTokens::query();
		if($request->search){
			$search = trim($request->search);
			OauthAccessTokens::search($query, $search);
		}
		$orderby = $request->orderby ?? "oauth_access_tokens.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, OauthAccessTokens::listFields());
		return $this->respond($records);
	}
}
