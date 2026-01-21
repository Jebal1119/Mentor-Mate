<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Students extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'students';
	

	/**
     * The table primary key field
     *
     * @var string
     */
	protected $primaryKey = 'id';
	

	/**
     * Table fillable fields
     *
     * @var array
     */
	protected $fillable = ["name","register_number","department","specialization","batch_number","hostel","cgpa","parent_id","mentor_id","student_id"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				name LIKE ?  OR 
				register_number LIKE ?  OR 
				department LIKE ?  OR 
				specialization LIKE ?  OR 
				hostel LIKE ?  OR 
				parent_id LIKE ?  OR 
				id LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
		];
		//setting search conditions
		$query->whereRaw($search_condition, $search_params);
	}
	

	/**
     * return list page fields of the model.
     * 
     * @return array
     */
	public static function listFields(){
		return [ 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id", 
			"id" 
		];
	}
	

	/**
     * return exportList page fields of the model.
     * 
     * @return array
     */
	public static function exportListFields(){
		return [ 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id", 
			"id" 
		];
	}
	

	/**
     * return view page fields of the model.
     * 
     * @return array
     */
	public static function viewFields(){
		return [ 
			"id", 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id" 
		];
	}
	

	/**
     * return exportView page fields of the model.
     * 
     * @return array
     */
	public static function exportViewFields(){
		return [ 
			"id", 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id" 
		];
	}
	

	/**
     * return edit page fields of the model.
     * 
     * @return array
     */
	public static function editFields(){
		return [ 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id", 
			"id" 
		];
	}
	

	/**
     * return myStudents page fields of the model.
     * 
     * @return array
     */
	public static function myStudentsFields(){
		return [ 
			"id", 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id" 
		];
	}
	

	/**
     * return exportMyStudents page fields of the model.
     * 
     * @return array
     */
	public static function exportMyStudentsFields(){
		return [ 
			"id", 
			"name", 
			"register_number", 
			"department", 
			"specialization", 
			"batch_number", 
			"hostel", 
			"cgpa", 
			"parent_id", 
			"mentor_id", 
			"student_id" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
