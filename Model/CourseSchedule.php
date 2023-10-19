<?php

class CourseSchedule extends AppModel {

	public $recursive = -1;

	public $actsAs = array('Containable');

  public $hasMany = array (

    'ClassSchedule' => array(

      'foreignKey' => 'course_schedule_id'

    ),
    
  );

  public $belongsTo = array (

    'Employee' => array(

      'foreignKey' => 'faculty_id'

    ),

    'Course' => array(

      'foreignKey' => 'course_id'

    ),

    'AcademicTerm' => array(

      'foreignKey' => 'academic_term_id'

    ),
    
  );

  public function getAllCourseSchedule($conditions=array()){

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $course_id = @$conditions['course_id'];

    return "SELECT

        CourseSchedule.*,

        Employee.full_name

      FROM

        course_schedules as CourseSchedule LEFT JOIN 

        college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN 

        (

        	SELECT 

        		Employee.id,

        		CONCAT(IFNULL(Employee.code,'No employee number'),' - ',Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name

        	FROM

        		employees as Employee

        	WHERE

        		Employee.visible = true

        ) as Employee ON Employee.id = CourseSchedule.faculty_id


      WHERE

        CourseSchedule.visible = true $academic_term_id $course_id AND

        CollegeBlock.visible = true AND

        (

          CourseSchedule.academic_term_id   LIKE  '%$search%' OR

          CourseSchedule.class_name       		LIKE  '%$search%' OR

          Employee.full_name       		      LIKE  '%$search%'

        )

      ORDER BY 

        Employee.full_name ASC,CourseSchedule.class_name ASC
        
    ";

  }

  public function countAllCourseSchedule($conditions = array()) {

    $search = @$conditions['search'];

    $academic_term_id = @$conditions['academic_term_id'];

    $course_id = @$conditions['course_id'];

    return "SELECT

        count(*) as total

      FROM

        course_schedules as CourseSchedule LEFT JOIN 

        college_blocks as CollegeBlock ON CollegeBlock.id = CourseSchedule.block_id LEFT JOIN 

        (

        	SELECT 

        		Employee.id,

        		CONCAT(IFNULL(Employee.code,'No employee number'),' - ',Employee.family_name, ', ', IFNULL(Employee.given_name,''),'', IFNULL(CONCAT(' ',Employee.middle_name), '')) as full_name

        	FROM

        		employees as Employee

        	WHERE

        		Employee.visible = true

        ) as Employee ON Employee.id = CourseSchedule.faculty_id


      WHERE

        CourseSchedule.visible = true $academic_term_id $course_id AND

        CollegeBlock.visible = true AND

        (

          CourseSchedule.academic_term_id   LIKE  '%$search%' OR

          CourseSchedule.class_name       		LIKE  '%$search%' OR

          Employee.full_name       		      LIKE  '%$search%'

        )

    ";

  }

  public function paginate($conditions, $fields, $order, $limit, $page = 1, $recursive = null, $extra = array()) {

    $recursive = -1;

    // Mandatory to have

    $this->useTable = false;

    $sql = '';

    $sql .= $this->getAllCourseSchedule($extra['extra']['conditions']);

    // Adding LIMIT Clause

    $sql .= 'LIMIT ';

    $sql .= (($page - 1) * $limit) . ', ' . $limit;

    $results = $this->query($sql);

    return $results;

  }

  public function paginateCount($conditions = null, $recursive = 0, $extra = array()) {

    $sql = '';

    $sql .= $this->countAllCourseSchedule($extra['extra']['conditions']);

    $this->recursive = $recursive;

    $results = $this->query($sql);

    return $results[0][0]['total'];

  }

}