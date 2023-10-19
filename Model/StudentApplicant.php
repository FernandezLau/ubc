<?php

class StudentApplicant extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'College' => array(

      'foreignKey' => 'college_id'

    ),

    'StudentMonthlyFamilyIncome' => array(

      'foreignKey' => 'income_id'

    ),

    'Degree' => array(

      'foreignKey' => 'degree_id'

    ),

  );

  public function getAllStudentApplicant($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $college_id = @$conditions['college_id'];

    $degree_id = @$conditions['degree_id'];

    return "SELECT * FROM (

      SELECT

        StudentApplicant.*,

        College.name as c_name   

      FROM

        student_applicants as StudentApplicant LEFT JOIN

        (

          SELECT

            College.*

          FROM

            colleges as College

          WHERE 

            College.visible = true

        ) as College ON College.id = StudentApplicant.college_id

      WHERE

        StudentApplicant.visible = true $date $college_id $degree_id AND

        StudentApplicant.admitted = false AND

        (

          StudentApplicant.code         LIKE  '%$search%' OR

          StudentApplicant.first_name   LIKE  '%$search%' OR

          StudentApplicant.middle_name  LIKE  '%$search%' OR

          StudentApplicant.last_name    LIKE  '%$search%' OR

          College.name                  LIKE  '%$search%'

        )

      GROUP BY

        StudentApplicant.id

      ORDER BY 

        StudentApplicant.code ASC
        
    ) as StudentApplicant ";

  }

  public function countAllStudentApplicant($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    $college_id = @$conditions['college_id'];

    $degree_id = @$conditions['degree_id'];

    return "SELECT count(*) as total FROM (

      SELECT

        StudentApplicant.id

      FROM

        student_applicants as StudentApplicant LEFT JOIN

        (

          SELECT

            College.*

          FROM

            colleges as College

          WHERE 

            College.visible = true

        ) as College ON College.id = StudentApplicant.college_id

      WHERE

        StudentApplicant.visible = true $date $college_id $degree_id AND

        StudentApplicant.admitted = false AND

        (

          StudentApplicant.code         LIKE  '%$search%' OR

          StudentApplicant.first_name   LIKE  '%$search%' OR

          StudentApplicant.middle_name  LIKE  '%$search%' OR

          StudentApplicant.last_name    LIKE  '%$search%' OR

          College.name                  LIKE  '%$search%'

        )

      GROUP BY

        StudentApplicant.id
        
    ) as StudentApplicant ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudentApplicant($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudentApplicant($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}