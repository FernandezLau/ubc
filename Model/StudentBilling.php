<?php

class StudentBilling extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'Student' => array(

      'foreignKey' => 'student_id'

    ),

    'CollegeDepartmentProgram' => array(

      'foreignKey' => 'department_program_id'

    ),

  );

  public $hasMany = array(

    'StudentBillingSub' => array(

      'foreignKey' => 'student_billing_id'

    ),

  );


  public function getAllStudentBilling($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        StudentBilling.*,

        Student.student_no,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name

      FROM

        student_billings as StudentBilling LEFT JOIN

        students as Student ON StudentBilling.student_id = Student.id

      WHERE

        StudentBilling.visible = true AND

        (

          StudentBilling.code        LIKE  '%$search%'

        )

      ORDER BY 

        StudentBilling.id DESC
        
    ";

  }

  public function countAllStudentBilling($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        student_billings as StudentBilling LEFT JOIN

        students as Student ON StudentBilling.student_id = Student.id

      WHERE

        StudentBilling.visible = true AND

        (

          StudentBilling.code        LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudentBilling($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudentBilling($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}