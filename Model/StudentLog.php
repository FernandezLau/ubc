<?php

class StudentLog extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

  );

  public function getAllStudentLog($conditions=array()){

    $search = @$conditions['search'];


    return "SELECT

        StudentLog.*


      FROM

        student_logs as StudentLog  

      WHERE

        StudentLog.visible = true AND

        (

          StudentLog.student_name         LIKE  '%$search%' OR

          StudentLog.date 								LIKE  '%$search%' OR

          StudentLog.time 								LIKE  '%$search%' OR

          StudentLog.concern 							LIKE  '%$search%' 

        )
 
      ORDER BY 

        StudentLog.student_name ASC
        
    ";

  }

  public function countAllStudentLog($conditions = array()) {

    $search = @$conditions['search'];


    return "SELECT

        count(*) as total

       FROM

        student_logs as StudentLog

      WHERE

        StudentLog.visible = true AND

        (

          StudentLog.student_name         LIKE  '%$search%' OR

          StudentLog.date 								LIKE  '%$search%' OR

          StudentLog.time 								LIKE  '%$search%' OR

          StudentLog.concern 							LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllStudentLog($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllStudentLog($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}