<?php

class TransactionType extends AppModel {

  public $recursive = -1;

  public $actsAs = array('Containable');

  public $hasMany = array(

    'StudentRegistration' => array(

      'foreignKey' => 'transaction_type_id'

    )

  );

}