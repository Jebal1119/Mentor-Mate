<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Parents extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'parents';
	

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
	protected $fillable = ["parent_name","phone_number","email","address","working","annual_income","city","state","country","pincode"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				parent_name LIKE ?  OR 
				phone_number LIKE ?  OR 
				email LIKE ?  OR 
				address LIKE ?  OR 
				working LIKE ?  OR 
				annual_income LIKE ?  OR 
				city LIKE ?  OR 
				state LIKE ?  OR 
				country LIKE ?  OR 
				pincode LIKE ?  OR 
				id LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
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
			"parent_name", 
			"phone_number", 
			"email", 
			"address", 
			"working", 
			"annual_income", 
			"city", 
			"state", 
			"country", 
			"pincode", 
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
			"parent_name", 
			"phone_number", 
			"email", 
			"address", 
			"working", 
			"annual_income", 
			"city", 
			"state", 
			"country", 
			"pincode", 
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
			"parent_name", 
			"phone_number", 
			"email", 
			"address", 
			"working", 
			"annual_income", 
			"city", 
			"state", 
			"country", 
			"pincode" 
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
			"parent_name", 
			"phone_number", 
			"email", 
			"address", 
			"working", 
			"annual_income", 
			"city", 
			"state", 
			"country", 
			"pincode" 
		];
	}
	

	/**
     * return edit page fields of the model.
     * 
     * @return array
     */
	public static function editFields(){
		return [ 
			"parent_name", 
			"phone_number", 
			"email", 
			"address", 
			"working", 
			"annual_income", 
			"city", 
			"state", 
			"country", 
			"pincode", 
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
