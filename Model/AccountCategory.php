<?php

class AccountCategory extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllAccountCategory($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        AccountCategory.*

      FROM

        account_categories as AccountCategory

      WHERE

        AccountCategory.visible = true  AND

        (

          AccountCategory.name       LIKE  '%$search%' OR

          AccountCategory.short_name LIKE  '%$search%'

        )

      ORDER BY 

        AccountCategory.id DESC
        
    ";

  }

  public function countAllAccountCategory($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        account_categories as AccountCategory

      WHERE

        AccountCategory.visible = true  AND

        (

          AccountCategory.name       LIKE  '%$search%' OR

          AccountCategory.short_name LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccountCategory($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccountCategory($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}