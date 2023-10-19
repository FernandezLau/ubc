<?php

class QceAdminFaculty extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $useTable = false;

  public function getAllEmployee($conditions=array()){

    $search = @$conditions['search'];

    $term_id = @$conditions['term_id'];

    $college_id = @$conditions['college_id'];

    $department_id = @$conditions['department_id'];

    $program_id = @$conditions['program_id'];

    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name,

        (CASE WHEN Employee.code IS NULL THEN '(No employee number)' ELSE Employee.code END) as employee_no

      FROM

        employees as Employee

      WHERE

        Employee.visible = true $college_id AND

        Employee.active = true AND

        (

          Employee.code     LIKE  '%$search%' OR

          Employee.family_name     LIKE  '%$search%' OR

          Employee.given_name     LIKE  '%$search%' OR

          Employee.middle_name     LIKE  '%$search%'

        )

      GROUP BY

        Employee.id

      ORDER BY 

        full_name ASC
        
    ) as Employee ";

  }

  public function countAllEmployee($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        Employee.id

      FROM

        employees as Employee

      WHERE

        Employee.visible = true AND

        Employee.active = true AND

        (

          Employee.code     LIKE  '%$search%' OR

          Employee.family_name     LIKE  '%$search%' OR

          Employee.given_name     LIKE  '%$search%' OR

          Employee.middle_name     LIKE  '%$search%'

        )

      GROUP BY

        Employee.id
        
    ) as Employee ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllEmployee($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllEmployee($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}