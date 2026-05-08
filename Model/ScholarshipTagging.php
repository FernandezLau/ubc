<?php

class ScholarshipTagging extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'ScholarshipTagging' => array(

      'foreignKey' => 'student_id'

    ),

    'ScholarshipSub' => array(

      'foreignKey' => 'scholarship_subtype_id'

    ),

  );

  public function getAllScholarshipTagging($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        ScholarshipTagging.*

      FROM

        scholarship_taggings as ScholarshipTagging

      WHERE

        ScholarshipTagging.visible = true  AND

        (

          ScholarshipTagging.student_id       LIKE  '%$search%'
        
        )

      ORDER BY 

        ScholarshipTagging.id DESC
        
    ";

  }

  public function countAllScholarshipTagging($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        scholarship_taggings as ScholarshipTagging

      WHERE

        ScholarshipTagging.visible = true  AND

        (

          ScholarshipTagging.student_id       LIKE  '%$search%'
        
        )

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllScholarshipTagging($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllScholarshipTagging($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}