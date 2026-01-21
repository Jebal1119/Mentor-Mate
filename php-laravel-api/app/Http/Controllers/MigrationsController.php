<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\MigrationsAddRequest;
use App\Http\Requests\MigrationsEditRequest;
use App\Models\Migrations;
use Illuminate\Http\Request;
use Exception;
class MigrationsController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = Migrations::query();
		if($request->search){
			$search = trim($request->search);
			Migrations::search($query, $search);
		}
		$orderby = $request->orderby ?? "migrations.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, Migrations::listFields());
		return $this->respond($records);
	}
	

	/**
     * Select table record by ID
	 * @param string $rec_id
     * @return \Illuminate\View\View
     */
	function view($rec_id = null){
		$query = Migrations::query();
		$record = $query->findOrFail($rec_id, Migrations::viewFields());
		return $this->respond($record);
	}
}
