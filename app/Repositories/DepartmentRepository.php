<?php

namespace App\Repositories;

use App\Models\Department;
use App\Repositories\BaseRepository;

/**
 * Class HolidayRepository
 * @package App\Repositories
 * @version January 25, 2022, 11:19 am UTC
*/

class DepartmentRepository extends BaseRepository
{
    private $leaveYear ;
    private $listStatus = [1];//active
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'title',
        'description',
        'date',
        'status',
        'user_id'
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Department::class;
    }

    
}
