<?php

class CollegeDepartment extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'College' => array(

      'foreignKey' => 'college_id'

    ),

    'Department' => array(

      'foreignKey' => 'department_id'

    ),

  );

  public function getAllCollegeDepartment($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        CollegeDepartment.*,

        CONCAT(IFNULL(College.short_name,''),' :: ',IFNULL(College.name,'')) as college_name,

        CONCAT(IFNULL(Department.short_name,''),' :: ',IFNULL(Department.name,'')) as department_name

      FROM

        college_departments as CollegeDepartment LEFT JOIN

        colleges as College ON CollegeDepartment.college_id = College.id LEFT JOIN

        departments as Department ON CollegeDepartment.department_id = Department.id

      WHERE

        CollegeDepartment.visible = true AND

        College.visible = true AND

        Department.visible = true AND

        (

          College.name       LIKE  '%$search%' OR

          Department.name    LIKE  '%$search%'

        )

      GROUP BY

        CollegeDepartment.id

      ORDER BY 

        CollegeDepartment.id ASC
        
    ) as CollegeDepartment ";

  }

  public function countAllCollegeDepartment($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        CollegeDepartment.id

      FROM

        college_departments as CollegeDepartment LEFT JOIN

        colleges as College ON CollegeDepartment.college_id = College.id LEFT JOIN

        departments as Department ON CollegeDepartment.department_id = Department.id

      WHERE

        CollegeDepartment.visible = true AND

        College.visible = true AND

        Department.visible = true AND

        (

          College.name       LIKE  '%$search%' OR

          Department.name    LIKE  '%$search%'

        )

      GROUP BY

        CollegeDepartment.id
        
    ) as CollegeDepartment ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCollegeDepartment($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCollegeDepartment($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}