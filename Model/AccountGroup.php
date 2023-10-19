<?php

class AccountGroup extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllAccountGroup($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        AccountGroup.*

      FROM

        account_groups as AccountGroup

      WHERE

        AccountGroup.visible = true  AND

        (

          AccountGroup.name       LIKE  '%$search%' OR

          AccountGroup.short_name LIKE  '%$search%'

        )

      ORDER BY 

        AccountGroup.id DESC
        
    ";

  }

  public function countAllAccountGroup($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        account_groups as AccountGroup

      WHERE

        AccountGroup.visible = true  AND

        (

          AccountGroup.name       LIKE  '%$search%' OR

          AccountGroup.short_name LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccountGroup($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccountGroup($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}