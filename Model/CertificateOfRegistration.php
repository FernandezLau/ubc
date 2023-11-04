<?php

class CertificateOfRegistration extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public function getAllCertificateOfRegistration($conditions=array()){

    $student_id = @$conditions['student_id'];

    return "

      SELECT

        CertificateOfRegistration.*,

        AcademicTerm.school_year,

        AcademicTerm.semester

      FROM

        cor_student_registrations as CertificateOfRegistration LEFT JOIN 

        academic_terms as AcademicTerm ON AcademicTerm.id = CertificateOfRegistration.academic_term_id

      WHERE

        CertificateOfRegistration.visible = true AND 

        CertificateOfRegistration.student_id = $student_id

      ORDER BY 

        CertificateOfRegistration.id ASC
        
    ";

  }

  public function countAllCertificateOfRegistration($conditions = array()) {

    $student_id = @$conditions['student_id'];

    return "

      SELECT

        count(*) as total

      FROM

        cor_student_registrations as CertificateOfRegistration 

      WHERE

        CertificateOfRegistration.visible = true AND 

        CertificateOfRegistration.student_id = $student_id

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCertificateOfRegistration($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCertificateOfRegistration($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}