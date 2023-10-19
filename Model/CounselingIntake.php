<?php

class CounselingIntake extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

    'Student' => array(

      'foreignKey' => 'student_id'

    ),

  );

  public function getAllCounselingIntake($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        CounselingIntake.*,

        Student.id,

        Student.date_of_birth,

        CONCAT(Student.first_name, ', ', IFNULL(Student.last_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name

      FROM

        counseling_intakes as CounselingIntake LEFT JOIN

        students as Student ON CounselingIntake.student_id = Student.id


      WHERE

        CounselingIntake.visible = true  AND

        Student.visible = true  AND

        (
 

          CounselingIntake.student_name		          LIKE  '%$search%' OR

          CounselingIntake.year_level_term          LIKE  '%$search%' OR

          CounselingIntake.address           				LIKE  '%$search%' OR

          CounselingIntake.contact_no          			LIKE  '%$search%' 


        )

      ORDER BY 

        CounselingIntake.student_name ASC
        
    ";

  }

  public function countAllCounselingIntake($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        counseling_intakes as CounselingIntake LEFT JOIN

        students as Student ON CounselingIntake.student_id = Student.id


      WHERE

        CounselingIntake.visible = true  AND

        (
 

          CounselingIntake.student_name		          LIKE  '%$search%' OR

          CounselingIntake.year_level_term          LIKE  '%$search%' OR

          CounselingIntake.address           				LIKE  '%$search%' OR

          CounselingIntake.contact_no          			LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCounselingIntake($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCounselingIntake($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}