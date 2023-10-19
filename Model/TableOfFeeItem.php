<?php

class TableOfFeeItem extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'ChartOfAccount' => array(

      'foreignKey' => 'account_id'

    ),

  );

}