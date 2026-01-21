<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\OauthClientsAddRequest;
use App\Http\Requests\OauthClientsEditRequest;
use App\Models\OauthClients;
use Illuminate\Http\Request;
use Exception;
class OauthClientsController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = OauthClients::query();
		if($request->search){
			$search = trim($request->search);
			OauthClients::search($query, $search);
		}
		$orderby = $request->orderby ?? "oauth_clients.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, OauthClients::listFields());
		return $this->respond($records);
	}
}
