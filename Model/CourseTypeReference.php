<?php

class CourseTypeReference extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCourseTypeReference($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        CourseTypeReference.*

      FROM

        course_type_references as CourseTypeReference

      WHERE

        CourseTypeReference.visible = true  AND

        (

          CourseTypeReference.type       LIKE  '%$search%'

        )

      ORDER BY 

        CourseTypeReference.id DESC
        
    ";

  }

  public function countAllCourseTypeReference($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        course_type_references as CourseTypeReference

      WHERE

        CourseTypeReference.visible = true  AND

        (

          CourseTypeReference.type       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCourseTypeReference($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCourseTypeReference($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}