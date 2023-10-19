<?php

class Scholarship extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array (

    'Provider' => array(

      'foreignKey' => 'provider_id'

    ),

    'Category' => array(

      'foreignKey' => 'category_id'
    )

  );

  public $hasMany = array(

    'ScholarshipSub' => array(

      'foreignKey' => 'scholarship_id'

    ),

  );

  public function getAllScholarship($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        Scholarship.*,

        Provider.name,

        Category.name

      FROM

        scholarships as Scholarship LEFT JOIN

        providers as Provider ON Scholarship.provider_id = Provider.id LEFT JOIN

        categories as Category ON Scholarship.category_id = Category.id


      WHERE

        Scholarship.visible = true  AND

        (

          Scholarship.name       	 	LIKE  '%$search%' OR

          Provider.name       			LIKE  '%$search%' OR

          Category.name       LIKE  '%$search%'


        )

      ORDER BY 

        Scholarship.name ASC
        
    ";

  }

  public function countAllScholarship($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        scholarships as Scholarship

        LEFT JOIN

        providers as Provider ON Scholarship.provider_id = Provider.id LEFT JOIN

        categories as Category ON Scholarship.category_id = Category.id

      WHERE

        Scholarship.visible = true  AND

        (

          Scholarship.name       		LIKE  '%$search%' OR

          Provider.name       			LIKE  '%$search%' OR

          Category.name       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllScholarship($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllScholarship($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}