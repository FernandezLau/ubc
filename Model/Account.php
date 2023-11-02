<?php

class Account extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array(

    'AccountFee' => array(

      'foreignKey' => 'account_id'

    ),

  );

  public function getAllAccount($conditions=array()){

    $search = @$conditions['search'];

    $student_id = @$conditions['student_id'];

    return "SELECT

        Account.id,

        Account.remarks,

        Account.created,

        User.full_name,

        User.role,

        ClearanceStatus.status

      FROM

        accounts as Account LEFT JOIN

        (

          SELECT  

            ClearanceStatus.id,

            ClearanceStatus.status

          FROM

            clearance_statuses as ClearanceStatus

          WHERE 

            ClearanceStatus.visible = true

        ) as ClearanceStatus ON ClearanceStatus.id = Account.status_id LEFT JOIN

        (

          SELECT  

            User.id,

            CONCAT(User.last_name, ', ', IFNULL(User.first_name ,''),'', IFNULL(CONCAT(' ',User.middle_name), '')) as full_name, 

            Role.name as role

          FROM

            users as User  LEFT JOIN

            roles as Role ON Role.id = User.roleId

          WHERE 

            User.visible = true AND

            Role.visible = true

        ) as User ON User.id = Account.userId

      WHERE

        Account.visible = true $student_id AND

        Account.status_id = 2 AND

        (

          Account.id  LIKE  '%$search%' OR

          Account.remarks  LIKE  '%$search%' OR

          Account.created  LIKE  '%$search%' OR 

          ClearanceStatus.status  LIKE  '%$search%' OR

          User.full_name  LIKE  '%$search%' OR

          User.role  LIKE  '%$search%'

        )

      ORDER BY 

        Account.id DESC
        
    ";

  }

  public function countAllAccount($conditions = array()) {

    $search = @$conditions['search'];

    $student_id = @$conditions['student_id'];

    return "SELECT

        count(*) as total

      FROM

        accounts as Account LEFT JOIN

        (

          SELECT  

            ClearanceStatus.id,

            ClearanceStatus.status

          FROM

            clearance_statuses as ClearanceStatus

          WHERE 

            ClearanceStatus.visible = true

        ) as ClearanceStatus ON ClearanceStatus.id = Account.status_id LEFT JOIN

        (

          SELECT  

            User.id,

            CONCAT(User.last_name, ', ', IFNULL(User.first_name ,''),'', IFNULL(CONCAT(' ',User.middle_name), '')) as full_name, 

            Role.name as role

          FROM

            users as User  LEFT JOIN

            roles as Role ON Role.id = User.roleId

          WHERE 

            User.visible = true AND

            Role.visible = true

        ) as User ON User.id = Account.userId

      WHERE

        Account.visible = true $student_id AND

        Account.status_id = 2 AND

        (

          Account.id  LIKE  '%$search%' OR

          Account.remarks  LIKE  '%$search%' OR

          Account.created  LIKE  '%$search%' OR 

          ClearanceStatus.status  LIKE  '%$search%' OR

          User.full_name  LIKE  '%$search%' OR

          User.role  LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllAccount($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllAccount($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}