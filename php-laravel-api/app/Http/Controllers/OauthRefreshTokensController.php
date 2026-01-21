<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\OauthRefreshTokensAddRequest;
use App\Http\Requests\OauthRefreshTokensEditRequest;
use App\Models\OauthRefreshTokens;
use Illuminate\Http\Request;
use Exception;
class OauthRefreshTokensController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = OauthRefreshTokens::query();
		if($request->search){
			$search = trim($request->search);
			OauthRefreshTokens::search($query, $search);
		}
		$orderby = $request->orderby ?? "oauth_refresh_tokens.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, OauthRefreshTokens::listFields());
		return $this->respond($records);
	}
}
