<?php

class ReferralSlip extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

    'Course' => array(

      'foreignKey' => 'course_id'

    ),

    'Student' => array(

      'foreignKey' => 'student_id'

    ),

  );

  public function getAllReferralSlip($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        ReferralSlip.*,

        ReferralSlip.reason,

        ReferralSlip.remarks,

        ReferralSlip.year,

        Course.code,

        Student.id,

        CONCAT(Student.first_name, ', ', IFNULL(Student.last_name,''),'', IFNULL(CONCAT(' ',Student.middle_name), '')) as full_name

      FROM

        referral_slips as ReferralSlip LEFT JOIN

        courses as Course ON ReferralSlip.course_id = Course.id LEFT JOIN

        students as Student ON ReferralSlip.student_id = Student.id


      WHERE

        ReferralSlip.visible = true  AND

        (
 

          ReferralSlip.course_id		          LIKE  '%$search%' OR

          ReferralSlip.student_id             LIKE  '%$search%' 


        )

      ORDER BY 

        ReferralSlip.code DESC
        
    ";

  }

  public function countAllReferralSlip($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        referral_slips as ReferralSlip LEFT JOIN

        courses as Course ON ReferralSlip.course_id = Course.id LEFT JOIN

        students as Student ON ReferralSlip.student_id = Student.id


      WHERE

      	Student.visible = true AND

        ReferralSlip.visible = true AND 
        (
 

          ReferralSlip.course_id		          LIKE  '%$search%' OR

          ReferralSlip.student_id             LIKE  '%$search%' 

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllReferralSlip($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllReferralSlip($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}