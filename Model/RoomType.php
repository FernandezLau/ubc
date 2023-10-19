<?php

class RoomType extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllRoomType($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT

        RoomType.*

      FROM

        room_types as RoomType

      WHERE

        RoomType.visible = true  AND

        (

          RoomType.room_type    LIKE  '%$search%' OR

          RoomType.active       LIKE  '%$search%'

        )

      ORDER BY 

        RoomType.id ASC
        
    ";

  }

  public function countAllRoomType($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT

        count(*) as total

       FROM

        room_types as RoomType

      WHERE

        RoomType.visible = true  AND

        (

          RoomType.room_type    LIKE  '%$search%' OR

          RoomType.active       LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRoomType($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRoomType($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}