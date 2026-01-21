<?php 

namespace App\Exports;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
class UserListExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
	
	protected $query;
	
    public function __construct($query)
    {
        $this->query = $query->select(User::exportListFields());
    }
	
    public function query()
    {
        return $this->query;
    }
	
	public function headings(): array
    {
        return [
			'Username',
			'Email',
			'Telephone',
			'Photo',
			'User Role Id',
			'Parent Id',
			'Student Id',
			'Mentor Id'
        ];
    }
	
    public function map($record): array
    {
        return [
			$record->username,
			$record->email,
			$record->telephone,
			$record->photo,
			$record->user_role_id,
			$record->parent_id,
			$record->student_id,
			$record->mentor_id
        ];
    }
}
