<?php

class StudentProfile extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');


  public $belongsTo = array(

    'Student' => array(

      'foreignKey' => 'student_id'

    ),

  );


  public function getAllStudentProfile($conditions=array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];
    
    return "

      SELECT

        StudentProfile.*,

        CONCAT(Student.last_name, ', ', IFNULL(Student.first_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name,

        Student.student_no,

        Student.id

      FROM

        student_profiles as StudentProfile LEFT JOIN

        students as Student ON StudentProfile.student_id = Student.id 

      WHERE StudentProfile.visible = true $date AND

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%'

        )

        
      GROUP BY

        Student.id
        
    ";

  }

  public function countAllStudentProfile($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];
    
    return "

      SELECT

        count(*) as total
      FROM

        student_profiles as StudentProfile LEFT JOIN

        students as Student ON StudentProfile.student_id = Student.id 

      WHERE StudentProfile.visible = true $date AND

        (

          Student.student_no   LIKE  '%$search%' OR

          Student.first_name   LIKE  '%$search%' OR

          Student.middle_name  LIKE  '%$search%' OR

          Student.last_name    LIKE  '%$search%'

        )

        
      GROUP BY

        Student.id
        
    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudentProfile($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudentProfile($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}