<?php

class Employee extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'College' => array(

      'foreignKey' => 'college_id'

    ),

  );

  public $hasMany = array(

    'CourseSchedule' => array(

      'foreignKey' => 'course_schedule_id'

    ),

  );

  public $virtualFields = array(

    'full_name' => 'CONCAT(Employee.family_name, ", ", IFNULL(Employee.given_name,""),IFNULL(CONCAT(" ",Employee.middle_name),""))',

    'proper_name' => 'CONCAT(Employee.given_name," ",IFNULL(CONCAT(" ",Employee.middle_name,"."),"")," ",Employee.family_name)',

    'proper_name1' => 'CONCAT(Employee.given_name," ",IFNULL(CONCAT(" ",SUBSTRING(Employee.middle_name,1,1),"."),"")," ",Employee.family_name)'

  ); 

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

        CONCAT(College.code,' - ',College.name) as college,

        LEFT(Employee.gender,1) as gender_tmp

      FROM

        employees as Employee LEFT JOIN

        colleges as College ON Employee.college_id =  College.id

      WHERE

        Employee.visible = true $college_id AND

        Employee.active = true AND

        College.visible = true AND

        (

          Employee.code     LIKE  '%$search%' OR

          Employee.family_name     LIKE  '%$search%' OR

          Employee.given_name     LIKE  '%$search%' OR

          Employee.middle_name     LIKE  '%$search%' OR

          College.code     LIKE  '%$search%' OR

          College.name     LIKE  '%$search%'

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

        employees as Employee LEFT JOIN

        colleges as College ON Employee.college_id =  College.id

      WHERE

        Employee.visible = true AND

        Employee.active = true AND

        College.visible = true AND

        (

          Employee.code     LIKE  '%$search%' OR

          Employee.family_name     LIKE  '%$search%' OR

          Employee.given_name     LIKE  '%$search%' OR

          Employee.middle_name     LIKE  '%$search%' OR

          College.code     LIKE  '%$search%' OR

          College.name     LIKE  '%$search%'

        )

      GROUP BY

        Employee.id
        
    ) as Employee ";

  }

  public function getAllFaculty($conditions=array()){

    $search = @$conditions['search'];

    $term_id = @$conditions['term_id'];

    $college_id = @$conditions['college_id'];

    $department_id = @$conditions['department_id'];

    $program_id = @$conditions['program_id'];
    
    return "SELECT * FROM (

      SELECT

        Employee.*,

        CONCAT(College.code,' - ',College.name) as college,

        LEFT(Employee.gender,1) as gender_tmp,

        EmployeeUser.email,

        EmployeeUser.password_tmp

      FROM

        employees as Employee LEFT JOIN

        colleges as College ON Employee.college_id =  College.id LEFT JOIN

        (

          SELECT 

            EmployeeUser.*

          FROM

            employee_users as EmployeeUser

          WHERE

            EmployeeUser.visible = true

        ) as EmployeeUser ON EmployeeUser.employee_id = Employee.id

      WHERE

        Employee.visible = true $college_id AND

        College.visible = true AND

        (

          Employee.code     LIKE  '%$search%' OR

          College.code     LIKE  '%$search%' OR

          College.name     LIKE  '%$search%'

        )

      GROUP BY

        Employee.id

      ORDER BY 

        Employee.code ASC
        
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