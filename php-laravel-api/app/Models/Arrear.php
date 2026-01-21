<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Arrear extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'arrear';
	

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
	protected $fillable = ["subject_code","subject_name","semester","year","status","student_id","parent_id","mentor_id"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				subject_code LIKE ?  OR 
				subject_name LIKE ?  OR 
				status LIKE ?  OR 
				mentor_id LIKE ?  OR 
				id LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%","%$text%"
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
			"subject_code", 
			"subject_name", 
			"semester", 
			"year", 
			"status", 
			"student_id", 
			"parent_id", 
			"mentor_id", 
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
			"subject_code", 
			"subject_name", 
			"semester", 
			"year", 
			"status", 
			"student_id", 
			"parent_id", 
			"mentor_id", 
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
			"subject_code", 
			"subject_name", 
			"semester", 
			"year", 
			"status", 
			"student_id", 
			"parent_id", 
			"mentor_id" 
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
			"subject_code", 
			"subject_name", 
			"semester", 
			"year", 
			"status", 
			"student_id", 
			"parent_id", 
			"mentor_id" 
		];
	}
	

	/**
     * return edit page fields of the model.
     * 
     * @return array
     */
	public static function editFields(){
		return [ 
			"subject_code", 
			"subject_name", 
			"semester", 
			"year", 
			"status", 
			"student_id", 
			"parent_id", 
			"mentor_id", 
			"id" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
