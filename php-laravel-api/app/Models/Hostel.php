<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Hostel extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'hostel';
	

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
	protected $fillable = ["hostel_name","room_number","roomate_1","roomate_2","roomate_3","roomate_4"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				id LIKE ?  OR 
				hostel_name LIKE ?  OR 
				room_number LIKE ?  OR 
				roomate_1 LIKE ?  OR 
				roomate_2 LIKE ?  OR 
				roomate_3 LIKE ?  OR 
				roomate_4 LIKE ? 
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
			"id", 
			"hostel_name", 
			"room_number", 
			"roomate_1", 
			"roomate_2", 
			"roomate_3", 
			"roomate_4" 
		];
	}
	

	/**
     * return exportList page fields of the model.
     * 
     * @return array
     */
	public static function exportListFields(){
		return [ 
			"id", 
			"hostel_name", 
			"room_number", 
			"roomate_1", 
			"roomate_2", 
			"roomate_3", 
			"roomate_4" 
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
			"hostel_name", 
			"room_number", 
			"roomate_1", 
			"roomate_2", 
			"roomate_3", 
			"roomate_4" 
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
			"hostel_name", 
			"room_number", 
			"roomate_1", 
			"roomate_2", 
			"roomate_3", 
			"roomate_4" 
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
			"hostel_name", 
			"room_number", 
			"roomate_1", 
			"roomate_2", 
			"roomate_3", 
			"roomate_4" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
