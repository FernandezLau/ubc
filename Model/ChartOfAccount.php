<?php

class ChartOfAccount extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'AccountGroup' => array(

      'foreignKey' => 'account_group_id'

    ),

    'AccountClassification' => array(

      'foreignKey' => 'account_classification_id'

    ),

    'AccountCategory' => array(

      'foreignKey' => 'account_category_id'

    ),

    'AccountSet' => array(

      'foreignKey' => 'account_set_id'

    ),

  );

  public function getAllChartOfAccount($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        ChartOfAccount.*,

        AccountGroup.name as group_name,

        AccountClassification.name as classification_name,

        AccountCategory.name as category_name,

        AccountSet.name as account_set

      FROM

        chart_of_accounts as ChartOfAccount LEFT JOIN

        (

          SELECT

            AccountGroup.*

          FROM

            account_groups as AccountGroup

          WHERE

            AccountGroup.visible = true

        ) AS AccountGroup ON AccountGroup.id = ChartOfAccount.account_group_id LEFT JOIN

        (

          SELECT

            AccountClassification.*

          FROM

            account_classifications as AccountClassification

          WHERE

            AccountClassification.visible = true

        ) AS AccountClassification ON AccountClassification.id = ChartOfAccount.account_classification_id LEFT JOIN

        (

          SELECT

            AccountCategory.*

          FROM

            account_categories as AccountCategory

          WHERE

            AccountCategory.visible = true

        ) AS AccountCategory ON AccountCategory.id = ChartOfAccount.account_category_id LEFT JOIN

        (

          SELECT

            AccountSet.*

          FROM

            account_sets as AccountSet

          WHERE

            AccountSet.visible = true

        ) AS AccountSet ON AccountSet.id = ChartOfAccount.account_set_id

      WHERE

        ChartOfAccount.visible = true AND

        (

          ChartOfAccount.code   LIKE  '%$search%' OR

          ChartOfAccount.name   LIKE  '%$search%' OR

          ChartOfAccount.short_name   LIKE  '%$search%' OR

          AccountGroup.name   LIKE  '%$search%' OR

          AccountClassification.name   LIKE  '%$search%' OR

          AccountCategory.name   LIKE  '%$search%' OR

          AccountSet.name   LIKE  '%$search%'

        )

      GROUP BY

        ChartOfAccount.id

      ORDER BY 

        ChartOfAccount.code ASC
        
    ) as ChartOfAccount ";

  }

  public function countAllChartOfAccount($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        ChartOfAccount.id

      FROM

        chart_of_accounts as ChartOfAccount LEFT JOIN

        (

          SELECT

            AccountGroup.*

          FROM

            account_groups as AccountGroup

          WHERE

            AccountGroup.visible = true

        ) AS AccountGroup ON AccountGroup.id = ChartOfAccount.account_group_id LEFT JOIN

        (

          SELECT

            AccountClassification.*

          FROM

            account_classifications as AccountClassification

          WHERE

            AccountClassification.visible = true

        ) AS AccountClassification ON AccountClassification.id = ChartOfAccount.account_classification_id LEFT JOIN

        (

          SELECT

            AccountCategory.*

          FROM

            account_categories as AccountCategory

          WHERE

            AccountCategory.visible = true

        ) AS AccountCategory ON AccountCategory.id = ChartOfAccount.account_category_id LEFT JOIN

        (

          SELECT

            AccountSet.*

          FROM

            account_sets as AccountSet

          WHERE

            AccountSet.visible = true

        ) AS AccountSet ON AccountSet.id = ChartOfAccount.account_set_id

      WHERE

        ChartOfAccount.visible = true AND

        (

          ChartOfAccount.code   LIKE  '%$search%' OR

          ChartOfAccount.name   LIKE  '%$search%' OR

          ChartOfAccount.short_name   LIKE  '%$search%' OR

          AccountGroup.name   LIKE  '%$search%' OR

          AccountClassification.name   LIKE  '%$search%' OR

          AccountCategory.name   LIKE  '%$search%' OR

          AccountSet.name   LIKE  '%$search%'

        )

      GROUP BY

        ChartOfAccount.id
        
    ) as ChartOfAccount ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllChartOfAccount($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllChartOfAccount($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}