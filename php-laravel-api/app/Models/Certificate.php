<?php 
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Certificate extends Model 
{
	

	/**
     * The table associated with the model.
     *
     * @var string
     */
	protected $table = 'certificate';
	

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
	protected $fillable = ["course_completed","course_name","project","project_completed","about_project","conference_paper","journal_publishes","patent_applied","workshops_seminars","competitions_attended"];
	

	/**
     * Set search query for the model
	 * @param \Illuminate\Database\Eloquent\Builder $query
	 * @param string $text
     */
	public static function search($query, $text){
		//search table record 
		$search_condition = '(
				id LIKE ?  OR 
				course_completed LIKE ?  OR 
				course_name LIKE ?  OR 
				project LIKE ?  OR 
				project_completed LIKE ?  OR 
				about_project LIKE ?  OR 
				conference_paper LIKE ?  OR 
				journal_publishes LIKE ?  OR 
				patent_applied LIKE ?  OR 
				workshops_seminars LIKE ?  OR 
				competitions_attended LIKE ? 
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
			"id", 
			"course_completed", 
			"course_name", 
			"project", 
			"project_completed", 
			"about_project", 
			"conference_paper", 
			"journal_publishes", 
			"patent_applied", 
			"workshops_seminars", 
			"competitions_attended" 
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
			"course_completed", 
			"course_name", 
			"project", 
			"project_completed", 
			"about_project", 
			"conference_paper", 
			"journal_publishes", 
			"patent_applied", 
			"workshops_seminars", 
			"competitions_attended" 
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
			"course_completed", 
			"course_name", 
			"project", 
			"project_completed", 
			"about_project", 
			"conference_paper", 
			"journal_publishes", 
			"patent_applied", 
			"workshops_seminars", 
			"competitions_attended" 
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
			"course_completed", 
			"course_name", 
			"project", 
			"project_completed", 
			"about_project", 
			"conference_paper", 
			"journal_publishes", 
			"patent_applied", 
			"workshops_seminars", 
			"competitions_attended" 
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
			"course_completed", 
			"course_name", 
			"project", 
			"project_completed", 
			"about_project", 
			"conference_paper", 
			"journal_publishes", 
			"patent_applied", 
			"workshops_seminars", 
			"competitions_attended" 
		];
	}
	

	/**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
	public $timestamps = false;
}
