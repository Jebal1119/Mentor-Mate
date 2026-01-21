<?php 
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
/**
 * Components Data Contoller
 * Use for getting values from the database for page components
 * Support raw query builder
 * @category Controller
 */
class Components_dataController extends Controller{
	public function __construct()
    {
        $this->middleware('auth:api', ['except' => []]);
    }
	/**
     * student_id_option_list Model Action
     * @return array
     */
	function student_id_option_list(Request $request){
		$sqltext = "SELECT  DISTINCT id AS value,student_id AS label FROM students ORDER BY student_id ASC";
		$query_params = [];
		$arr = DB::select($sqltext, $query_params);
		return $arr;
	}
	/**
     * parent_id_option_list Model Action
     * @return array
     */
	function parent_id_option_list(Request $request){
		$sqltext = "SELECT  DISTINCT id AS value,parent_name AS label FROM parents ORDER BY parent_name ASC";
		$query_params = [];
		$arr = DB::select($sqltext, $query_params);
		return $arr;
	}
	/**
     * mentor_id_option_list Model Action
     * @return array
     */
	function mentor_id_option_list(Request $request){
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM mentor ORDER BY name ASC";
		$query_params = [];
		$arr = DB::select($sqltext, $query_params);
		return $arr;
	}
	/**
     * role_id_option_list Model Action
     * @return array
     */
	function role_id_option_list(Request $request){
		$sqltext = "SELECT role_id as value, role_name as label FROM roles";
		$query_params = [];
		$arr = DB::select($sqltext, $query_params);
		return $arr;
	}
	/**
     * parent_id_option_list_2 Model Action
     * @return array
     */
	function parent_id_option_list_2(Request $request){
		$sqltext = "SELECT  DISTINCT id AS value,parent_name AS label FROM parents";
		$query_params = [];
		$arr = DB::select($sqltext, $query_params);
		return $arr;
	}
	/**
     * student_id_option_list_2 Model Action
     * @return array
     */
	function student_id_option_list_2(Request $request){
		$arr = [];
		if($request->search){
			$search = trim($request->search);
			$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM students WHERE name LIKE  :search  ORDER BY name ASC LIMIT 10" ;
			$query_params = [];
			$query_params['search'] = "%$search%";
			$arr = DB::select($sqltext, $query_params);
		}
		return $arr;
	}
	/**
     * parent_id_option_list_3 Model Action
     * @return array
     */
	function parent_id_option_list_3(Request $request){
		$arr = [];
		if($request->search){
			$search = trim($request->search);
			$sqltext = "SELECT  DISTINCT id AS value,parent_name AS label FROM parents WHERE parent_name LIKE  :search  ORDER BY parent_name ASC LIMIT 10" ;
			$query_params = [];
			$query_params['search'] = "%$search%";
			$arr = DB::select($sqltext, $query_params);
		}
		return $arr;
	}
	/**
     * mentor_id_option_list_2 Model Action
     * @return array
     */
	function mentor_id_option_list_2(Request $request){
		$arr = [];
		if($request->search){
			$search = trim($request->search);
			$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM mentor WHERE name LIKE  :search  ORDER BY name ASC LIMIT 10" ;
			$query_params = [];
			$query_params['search'] = "%$search%";
			$arr = DB::select($sqltext, $query_params);
		}
		return $arr;
	}
	/**
     * check if username value already exist in User
	 * @param string $value
     * @return bool
     */
	function user_username_exist(Request $request, $value){
		$exist = DB::table('user')->where('username', $value)->value('username');   
		if($exist){
			return "true";
		}
		return "false";
	}
	/**
     * check if email value already exist in User
	 * @param string $value
     * @return bool
     */
	function user_email_exist(Request $request, $value){
		$exist = DB::table('user')->where('email', $value)->value('email');   
		if($exist){
			return "true";
		}
		return "false";
	}
	/**
     * getcount_marks Model Action
     * @return Value
     */
	function getcount_marks(Request $request){
		$sqltext = "SELECT COUNT(*) AS num FROM marks";
		$query_params = [];
		$val = DB::select($sqltext, $query_params);
		return $val[0]->num;
	}
	/**
     * getcount_personaldetails Model Action
     * @return Value
     */
	function getcount_personaldetails(Request $request){
		$sqltext = "SELECT COUNT(*) AS num FROM personaldetails";
		$query_params = [];
		$val = DB::select($sqltext, $query_params);
		return $val[0]->num;
	}
	/**
     * getcount_students Model Action
     * @return Value
     */
	function getcount_students(Request $request){
		$sqltext = "SELECT COUNT(*) AS num FROM students";
		$query_params = [];
		$val = DB::select($sqltext, $query_params);
		return $val[0]->num;
	}
}
