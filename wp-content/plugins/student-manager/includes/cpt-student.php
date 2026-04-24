<?php

function sm_register_student_cpt() {

    $args = array(
        'label' => 'Sinh viên',
        'public' => true,
        'menu_icon' => 'dashicons-id',
        'supports' => array('title','editor'),
        'has_archive' => true,
    );

    register_post_type('student', $args);
}

add_action('init','sm_register_student_cpt');