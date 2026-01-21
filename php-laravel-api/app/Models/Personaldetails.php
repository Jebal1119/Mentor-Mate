<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Personaldetails extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'personaldetails';
	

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
	protected $fillable = ["name","age","date_of_birth","school_name","fathers_name","fathers_occuption","mothers_name","mothers_occupation","address","city","state","country","pincode","blood_group","disability","nationality"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				name LIKE ?  OR 
				school_name LIKE ?  OR 
				fathers_name LIKE ?  OR 
				fathers_occuption LIKE ?  OR 
				mothers_name LIKE ?  OR 
				mothers_occupation LIKE ?  OR 
				address LIKE ?  OR 
				city LIKE ?  OR 
				state LIKE ?  OR 
				country LIKE ?  OR 
				pincode LIKE ?  OR 
				blood_group LIKE ?  OR 
				disability LIKE ?  OR 
				nationality LIKE ?  OR 
				id LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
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
			"age", 
			"date_of_birth", 
			"school_name", 
			"fathers_name", 
			"fathers_occuption", 
			"mothers_name", 
			"mothers_occupation", 
			"address", 
			"city", 
			"state", 
			"country", 
			"pincode", 
			"blood_group", 
			"disability", 
			"nationality", 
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
			"age", 
			"date_of_birth", 
			"school_name", 
			"fathers_name", 
			"fathers_occuption", 
			"mothers_name", 
			"mothers_occupation", 
			"address", 
			"city", 
			"state", 
			"country", 
			"pincode", 
			"blood_group", 
			"disability", 
			"nationality", 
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
			"age", 
			"date_of_birth", 
			"school_name", 
			"fathers_name", 
			"fathers_occuption", 
			"mothers_name", 
			"mothers_occupation", 
			"address", 
			"city", 
			"state", 
			"country", 
			"pincode", 
			"blood_group", 
			"disability", 
			"nationality" 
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
			"age", 
			"date_of_birth", 
			"school_name", 
			"fathers_name", 
			"fathers_occuption", 
			"mothers_name", 
			"mothers_occupation", 
			"address", 
			"city", 
			"state", 
			"country", 
			"pincode", 
			"blood_group", 
			"disability", 
			"nationality" 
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
			"name", 
			"age", 
			"date_of_birth", 
			"school_name", 
			"fathers_name", 
			"fathers_occuption", 
			"mothers_name", 
			"mothers_occupation", 
			"address", 
			"city", 
			"state", 
			"country", 
			"pincode", 
			"blood_group", 
			"disability", 
			"nationality" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
