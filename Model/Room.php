<?php

class Room extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $belongsTo = array (

    'Building' => array(

      'foreignKey' => 'building_id'

    ),

    'RoomType' => array(

      'foreignKey' => 'room_type_id'
    )

  );

  public function getAllRoom($conditions=array()){

    $search = @$conditions['search'];

    $college_id = @$conditions['college_id'];

    $building_id = @$conditions['building_id'];

    return "SELECT

        Room.*,

        Building.name,

        RoomType.room_type
      

      FROM

        rooms as Room LEFT JOIN

        buildings as Building ON Room.building_id = Building.id LEFT JOIN

        room_types as RoomType ON Room.room_type_id = RoomType.id


      WHERE

        Room.visible = true $college_id $building_id AND

        (

          Room.code       LIKE  '%$search%' OR

          Room.name       LIKE  '%$search%' OR

          Room.short_name       LIKE  '%$search%' OR

          Room.capacity        LIKE  '%$search%' OR

          Room.remarks         LIKE  '%$search%' OR

          Room.active          LIKE  '%$search%' OR

          Building.name          LIKE  '%$search%'

        )

      ORDER BY  

        Room.id ASC
        
    ";

  }

  public function countAllRoom($conditions = array()) {

    $search = @$conditions['search'];

    $college_id = @$conditions['college_id'];

    $building_id = @$conditions['building_id'];

    return "SELECT

        count(*) as total

       FROM

        rooms as Room LEFT JOIN

        buildings as Building ON Room.building_id = Building.id LEFT JOIN

        room_types as RoomType ON Room.room_type_id = RoomType.id


      WHERE

        Room.visible = true $college_id $building_id AND

        (

          Room.code       LIKE  '%$search%' OR

          Room.name       LIKE  '%$search%' OR

          Room.short_name       LIKE  '%$search%' OR

          Room.capacity        LIKE  '%$search%' OR

          Room.remarks         LIKE  '%$search%' OR

          Room.active          LIKE  '%$search%' OR

          Building.name          LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllRoom($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllRoom($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}