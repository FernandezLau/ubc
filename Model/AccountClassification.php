<?php

class AccountClassification extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllAccountClassification($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        AccountClassification.*

      FROM

        account_classifications as AccountClassification

      WHERE

        AccountClassification.visible = true  AND

        (

          AccountClassification.name       LIKE  '%$search%' OR

          AccountClassification.short_name LIKE  '%$search%'

        )

      ORDER BY 

        AccountClassification.id DESC
        
    ";

  }

  public function countAllAccountClassification($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        account_classifications as AccountClassification

      WHERE

        AccountClassification.visible = true  AND

        (

          AccountClassification.name       LIKE  '%$search%' OR

          AccountClassification.short_name LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccountClassification($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccountClassification($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}