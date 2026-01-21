<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attendance extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'attendance';
	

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
	protected $fillable = ["register_number","semester","year","class_date","percentage_class","assembly_date","percentage_assembly","student_id","parent_id"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				register_number LIKE ?  OR 
				year LIKE ?  OR 
				id LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%"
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
			"register_number", 
			"semester", 
			"year", 
			"class_date", 
			"percentage_class", 
			"assembly_date", 
			"percentage_assembly", 
			"student_id", 
			"parent_id", 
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
			"register_number", 
			"semester", 
			"year", 
			"class_date", 
			"percentage_class", 
			"assembly_date", 
			"percentage_assembly", 
			"student_id", 
			"parent_id", 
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
			"register_number", 
			"semester", 
			"year", 
			"class_date", 
			"percentage_class", 
			"assembly_date", 
			"percentage_assembly", 
			"student_id", 
			"parent_id" 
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
			"register_number", 
			"semester", 
			"year", 
			"class_date", 
			"percentage_class", 
			"assembly_date", 
			"percentage_assembly", 
			"student_id", 
			"parent_id" 
		];
	}
	

	/**
     * return edit page fields of the model.
     * 
     * @return array
     */
	public static function editFields(){
		return [ 
			"id", 
			"register_number", 
			"semester", 
			"year", 
			"class_date", 
			"percentage_class", 
			"assembly_date", 
			"percentage_assembly", 
			"student_id", 
			"parent_id" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
