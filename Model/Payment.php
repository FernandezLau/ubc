<?php

class Payment extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $belongsTo = array(

    'PaymentMode' => array(

      'foreignKey' => 'payment_mode_id'

    ),

  );

  public $hasMany = array(

        'PaymentDetail' => array(

            'foreignKey' => 'payment_id',

        ),
        
    );

  public function getAllPayment($conditions=array()){

    $search = @$conditions['search'];

    $student = @$conditions['student'];


    return "

      SELECT

        StudentRegistration.*,

        TransactionType.description,

        CollegeProgram.name,

        CONCAT(AcademicTerm.school_year, ' ', AcademicTerm.semester) as YearTerm



      FROM

        student_registrations as StudentRegistration LEFT JOIN

        transaction_types as TransactionType ON TransactionType.id = StudentRegistration.transaction_type_id LEFT JOIN

        students as Student ON Student.id = StudentRegistration.student_id LEFT JOIN

        college_programs as CollegeProgram ON CollegeProgram.id = Student.program_id LEFT JOIN

        academic_terms as AcademicTerm ON AcademicTerm.id = StudentRegistration.academic_term_id 


      WHERE

        StudentRegistration.visible = true AND

        StudentRegistration.active = true AND

        StudentRegistration.visible = true AND 

        $student

        (

          StudentRegistration.id       LIKE  '%$search%'

        )

      GROUP BY

        StudentRegistration.id

      ORDER BY 

        StudentRegistration.id ASC
        
    ";

  }

  public function countAllPayment($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        StudentRegistration.id

      FROM

        student_registrations as StudentRegistration 

      WHERE

        StudentRegistration.visible = true AND

        StudentRegistration.active = true AND

        StudentRegistration.visible = true AND

        (

          StudentRegistration.id       LIKE  '%$search%'


        )

      GROUP BY

        StudentRegistration.id
        
    ) as StudentRegistration ";

  }

  public function getAllReceipt($conditions=array()){

    $search = @$conditions['search'];

    $student = @$conditions['student'];

    return "

      SELECT

        Payment.*,

        CONCAT(Student.last_name, ', ', Student.first_name, ' ', Student.middle_name) as full_name,

        AcademicTerm.school_year,

        AcademicTerm.semester,

        TransactionType.transaction_type

      FROM

        payments as Payment LEFT JOIN

        students as Student ON Student.id = Payment.student_id LEFT JOIN

        academic_terms as AcademicTerm ON Payment.term_id = AcademicTerm.id LEFT JOIN

        transaction_types as TransactionType ON TransactionType.id = Payment.transaction_type_id

      WHERE

        Payment.visible = true AND

        Payment.active = true AND

        $student AND

        (

          Payment.primary_refno       LIKE  '%$search%'

        )

      GROUP BY

        Payment.id

      ORDER BY 

        Payment.id ASC
        
    ";

  }

  public function countAllReceipt($conditions = array()) {

    $search = @$conditions['search'];

    return "SELECT count(*) as total FROM (

      SELECT

        Payment.id

      FROM

        payments as Payment LEFT JOIN

        students as Student ON Student.id = Payment.student_id LEFT JOIN

        academic_terms as AcademicTerm ON Payment.term_id = AcademicTerm.id LEFT JOIN

        transaction_types as TransactionType ON TransactionType.id = Payment.transaction_type_id

      WHERE

        Payment.visible = true AND

        Payment.active = true AND

        (

          Payment.primary_refno       LIKE  '%$search%'

        )

      GROUP BY

        Payment.id
        
    ) as Payment ";

  }  

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    if(@$extra['extra']['type'] == 'payment'){

      $sql .= $this->getAllPayment($extra['extra']['conditions']);

    }else if(@$extra['extra']['type'] == 'receipt'){

      $sql .= $this->getAllReceipt($extra['extra']['conditions']);

    }

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    if(@$extra['extra']['type'] == 'payment'){

      $sql .= $this->countAllPayment($extra['extra']['conditions']);

    }else if(@$extra['extra']['type'] == 'receipt'){

      $sql .= $this->countAllReceipt($extra['extra']['conditions']);

    }

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}