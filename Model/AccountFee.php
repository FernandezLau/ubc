<?php

class AccountFee extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'ChartOfAccount' => array(

      'foreignKey' => 'account_id'

    ),

    'Account' => array(

      'foreignKey' => 'account_id'

    ),

  );

 

  public function getAllAccountFee($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        AccountFee.*,

        CONCAT(ChartOfAccount.code,' - ',ChartOfAccount.name) as code

      FROM

        account_fees as AccountFee LEFT JOIN

        chart_of_accounts as ChartOfAccount ON AccountFee.account_id = ChartOfAccount.id

      WHERE

        AccountFee.visible = true AND

        ChartOfAccount.visible = true AND

        (

          ChartOfAccount.name       LIKE  '%$search%' OR

          ChartOfAccount.short_name LIKE  '%$search%' OR

          ChartOfAccount.code LIKE  '%$search%'

        )

      ORDER BY 

        AccountFee.id DESC
        
    ";

  }

  public function countAllAccountFee($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

      FROM

        account_fees as AccountFee LEFT JOIN

        chart_of_accounts as ChartOfAccount ON AccountFee.account_id = ChartOfAccount.id

      WHERE

        AccountFee.visible = true AND

        ChartOfAccount.visible = true AND

        (

          ChartOfAccount.name       LIKE  '%$search%' OR

          ChartOfAccount.short_name LIKE  '%$search%' OR

          ChartOfAccount.code LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccountFee($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccountFee($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}