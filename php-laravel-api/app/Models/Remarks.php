<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Remarks extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'remarks';
	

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
	protected $fillable = ["marks","leave","attendance","participation","compliment","complient"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				marks LIKE ?  OR 
				leave LIKE ?  OR 
				attendance LIKE ?  OR 
				participation LIKE ?  OR 
				compliment LIKE ?  OR 
				complient LIKE ?  OR 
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
			"marks", 
			"leave", 
			"attendance", 
			"participation", 
			"compliment", 
			"complient", 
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
			"marks", 
			"leave", 
			"attendance", 
			"participation", 
			"compliment", 
			"complient", 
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
			"marks", 
			"leave", 
			"attendance", 
			"participation", 
			"compliment", 
			"complient" 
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
			"marks", 
			"leave", 
			"attendance", 
			"participation", 
			"compliment", 
			"complient" 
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
			"marks", 
			"leave", 
			"attendance", 
			"participation", 
			"compliment", 
			"complient" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
