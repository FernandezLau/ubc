<?php

class UserLog extends AppModel {

  public $actsAs = array('Containable');

  public $belongsTo = array(

    'User' => array(

      'foreignKey' => 'userId'

    )

  );

  public function addLogs($description, $action,$code = null, $acct_id = null, $member_id = null) {

    $this->save(array(

      'userId'     =>  AuthComponent::user('id'),

      'action'     =>  $action,

      'code'     =>  $code,

      'description'=>  $description,

      'accounting_entry_id' => $acct_id,

      'member_id' => $member_id

    ));

  }

  public function getAllLogs($conditions = array()){

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        UserLog.*,

        User.*,

        CONCAT(User.last_name, ', ', User.first_name,'', IFNULL(CONCAT(' ',User.middle_name), '')) as full_name

      FROM

        user_logs as UserLog LEFT JOIN

        users as User ON User.id = UserLog.userId

      WHERE

        User.visible = true $date AND

        UserLog.visible = true AND

        (

          User.last_name          LIKE  '%$search%' OR 

          User.first_name         LIKE  '%$search%' OR 

          UserLog.action      LIKE  '%$search%' OR 

          UserLog.description LIKE  '%$search%' OR 

          UserLog.code        LIKE  '%$search%' OR 

          UserLog.created     LIKE  '%$search%'

        )

      ORDER BY 

        UserLog.created DESC
        
    ";

  }

  public function countAllLogs($conditions = array()) {

    $search = @$conditions['search'];

    $date = @$conditions['date'];

    return "SELECT

        count(*) as total

      FROM

        user_logs as UserLog LEFT JOIN

        users as User ON User.id = UserLog.userId

      WHERE

        User.visible = true $date AND

        UserLog.visible = true AND

        (

          User.last_name          LIKE  '%$search%' OR 

          User.first_name         LIKE  '%$search%' OR 

          UserLog.action      LIKE  '%$search%' OR 

          UserLog.description LIKE  '%$search%' OR 

          UserLog.code        LIKE  '%$search%' OR 

          UserLog.created     LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllLogs($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllLogs($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}

