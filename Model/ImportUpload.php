<?php

class ImportUpload extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'College' => array(

      'foreignKey' => 'college_id'

    ),

    'StudentMonthlyFamilyIncome' => array(

      'foreignKey' => 'income_id'

    ),

    'Degree' => array(

      'foreignKey' => 'degree_id'

    ),

  );

  public function getAllImportUpload($conditions=array()){

    $search = @$conditions['search'];

    return "SELECT * FROM (

      SELECT

        ImportUpload.*

      FROM

        import_uploads as ImportUpload

      WHERE

        ImportUpload.active = true AND

        ImportUpload.visible = true AND

        (

          ImportUpload.file_name         LIKE  '%$search%'

        )

      GROUP BY

        ImportUpload.id

      ORDER BY 

        ImportUpload.created DESC
        
    ) as ImportUpload ";

  }

  public function countAllImportUpload($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        ImportUpload.id

      FROM

        import_uploads as ImportUpload

      WHERE

        ImportUpload.active = true AND

        ImportUpload.visible = true AND

        (

          ImportUpload.file_name         LIKE  '%$search%'

        )

      GROUP BY

        ImportUpload.id
        
    ) as ImportUpload ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllImportUpload($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllImportUpload($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}