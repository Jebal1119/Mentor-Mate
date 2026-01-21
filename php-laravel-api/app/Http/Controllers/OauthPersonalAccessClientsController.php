<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\OauthPersonalAccessClientsAddRequest;
use App\Http\Requests\OauthPersonalAccessClientsEditRequest;
use App\Models\OauthPersonalAccessClients;
use Illuminate\Http\Request;
use Exception;
class OauthPersonalAccessClientsController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = OauthPersonalAccessClients::query();
		if($request->search){
			$search = trim($request->search);
			OauthPersonalAccessClients::search($query, $search);
		}
		$orderby = $request->orderby ?? "oauth_personal_access_clients.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, OauthPersonalAccessClients::listFields());
		return $this->respond($records);
	}
}
