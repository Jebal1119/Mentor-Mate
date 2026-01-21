<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Http\Requests\FailedJobsAddRequest;
use App\Http\Requests\FailedJobsEditRequest;
use App\Models\FailedJobs;
use Illuminate\Http\Request;
use Exception;
class FailedJobsController extends Controller
{
	

	/**
     * List table records
	 * @param  \Illuminate\Http\Request
     * @param string $fieldname //filter records by a table field
     * @param string $fieldvalue //filter value
     * @return \Illuminate\View\View
     */
	function index(Request $request, $fieldname = null , $fieldvalue = null){
		$query = FailedJobs::query();
		if($request->search){
			$search = trim($request->search);
			FailedJobs::search($query, $search);
		}
		$orderby = $request->orderby ?? "failed_jobs.id";
		$ordertype = $request->ordertype ?? "desc";
		$query->orderBy($orderby, $ordertype);
		if($fieldname){
			$query->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$records = $this->paginate($query, FailedJobs::listFields());
		return $this->respond($records);
	}
}
