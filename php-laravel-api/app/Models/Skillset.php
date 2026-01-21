<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Skillset extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'skillset';
	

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
	protected $fillable = ["problem_solving","clubs_activity","achievements","interests","hobbies","competions_attended","certificates_recieved","talent_area","domain_of_interest"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				id LIKE ?  OR 
				problem_solving LIKE ?  OR 
				clubs_activity LIKE ?  OR 
				achievements LIKE ?  OR 
				interests LIKE ?  OR 
				hobbies LIKE ?  OR 
				competions_attended LIKE ?  OR 
				certificates_recieved LIKE ?  OR 
				talent_area LIKE ?  OR 
				domain_of_interest LIKE ? 
		)';
		$search_params = [
			"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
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
			"problem_solving", 
			"clubs_activity", 
			"achievements", 
			"interests", 
			"hobbies", 
			"competions_attended", 
			"certificates_recieved", 
			"talent_area", 
			"domain_of_interest" 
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
			"problem_solving", 
			"clubs_activity", 
			"achievements", 
			"interests", 
			"hobbies", 
			"competions_attended", 
			"certificates_recieved", 
			"talent_area", 
			"domain_of_interest" 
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
			"problem_solving", 
			"clubs_activity", 
			"achievements", 
			"interests", 
			"hobbies", 
			"competions_attended", 
			"certificates_recieved", 
			"talent_area", 
			"domain_of_interest" 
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
			"problem_solving", 
			"clubs_activity", 
			"achievements", 
			"interests", 
			"hobbies", 
			"competions_attended", 
			"certificates_recieved", 
			"talent_area", 
			"domain_of_interest" 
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
			"problem_solving", 
			"clubs_activity", 
			"achievements", 
			"interests", 
			"hobbies", 
			"competions_attended", 
			"certificates_recieved", 
			"talent_area", 
			"domain_of_interest" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
